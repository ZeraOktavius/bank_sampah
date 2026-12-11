<?php

namespace App\Http\Controllers;

use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RedemptionController extends Controller
{
    /** Menampilkan riwayat penukaran untuk admin atau nasabah. */
    public function index(Request $request)
    {
        $isAdmin = $request->user()->isAdmin();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected', 'completed'])],
            'from' => ['nullable', 'date'],
            'to' => [
                'nullable',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    $from = $request->input('from');
                    if ($value && $from && strtotime((string) $from) !== false && strtotime((string) $value) < strtotime((string) $from)) {
                        $fail('Tanggal akhir tidak boleh lebih awal daripada tanggal awal.');
                    }
                },
            ],
        ]);

        $baseQuery = Redemption::query()->with([
            'user:id,name,email',
            'reward:id,name,points_required,is_system',
        ]);

        if (! $isAdmin) {
            $baseQuery->where('user_id', $request->user()->id);
        }

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ];

        $query = clone $baseQuery;

        if (! empty($filters['q'])) {
            $keyword = trim($filters['q']);
            $query->where(function (Builder $builder) use ($keyword, $isAdmin) {
                $builder->whereHas('reward', fn (Builder $rewardQuery) => $rewardQuery->where('name', 'like', "%{$keyword}%"));

                if ($isAdmin) {
                    $builder->orWhereHas('user', function (Builder $userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    });
                }

                $builder->orWhere('ewallet_number', 'like', "%{$keyword}%")
                    ->orWhere('ewallet_provider', 'like', "%{$keyword}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if (! empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $redemptions = $query->latest('created_at')->latest('id')->paginate(15)->withQueryString();

        return view('redemptions.index', compact('redemptions', 'summary', 'filters', 'isAdmin'));
    }

    /** Nasabah mengajukan penukaran hadiah biasa atau saldo e-wallet. */
    public function store(Request $request)
    {
        $authenticatedUser = $request->user();

        abort_unless(
            $authenticatedUser
                && $authenticatedUser->role === 'nasabah'
                && $authenticatedUser->is_active
                && $authenticatedUser->registration_status === 'approved',
            403,
            'Penukaran hadiah hanya tersedia untuk nasabah aktif yang sudah disetujui.'
        );

        $baseData = $request->validate([
            'reward_id' => ['required', 'integer', 'exists:rewards,id'],
        ]);

        $selectedReward = Reward::findOrFail($baseData['reward_id']);

        if ($selectedReward->is_system) {
            $data = $request->validate([
                'ewallet_provider' => ['required', Rule::in(['gopay', 'dana', 'ovo', 'shopeepay'])],
                'ewallet_number' => ['required', 'string', 'max:25', 'regex:/^(?:\\+?62|0)8[0-9]{7,11}$/'],
                'ewallet_amount' => ['required', 'integer', Rule::in([5000, 10000, 20000, 25000, 50000])],
            ], [
                'ewallet_number.regex' => 'Nomor e-wallet tidak valid. Gunakan nomor HP Indonesia, misalnya 081234567890.',
                'ewallet_amount.in' => 'Pilih nominal saldo e-wallet yang tersedia.',
            ]);

            $amount = (int) $data['ewallet_amount'];
            // Kebijakan konversi: 1 poin = Rp10. Nilai ini disimpan pada transaksi.
            $totalPoints = intdiv($amount, 10);

            DB::transaction(function () use ($data, $authenticatedUser, $selectedReward, $totalPoints, $amount) {
                $reward = Reward::query()->whereKey($selectedReward->id)->lockForUpdate()->firstOrFail();
                $member = User::query()->whereKey($authenticatedUser->id)->lockForUpdate()->firstOrFail();

                if (! $reward->is_system || ! $reward->is_active) {
                    throw ValidationException::withMessages([
                        'reward_id' => 'Hadiah saldo e-wallet sedang tidak tersedia. Silakan hubungi petugas.',
                    ]);
                }

                if ($member->role !== 'nasabah' || ! $member->is_active || $member->registration_status !== 'approved') {
                    throw ValidationException::withMessages([
                        'reward_id' => 'Akun nasabah belum aktif atau belum disetujui.',
                    ]);
                }

                if ($member->points_balance < $totalPoints) {
                    throw ValidationException::withMessages([
                        'ewallet_amount' => 'Saldo poin belum mencukupi untuk nominal e-wallet yang dipilih.',
                    ]);
                }

                $member->decrement('points_balance', $totalPoints);

                Redemption::create([
                    'user_id' => $member->id,
                    'reward_id' => $reward->id,
                    'quantity' => 1,
                    'total_points' => $totalPoints,
                    'status' => 'pending',
                    'ewallet_provider' => $data['ewallet_provider'],
                    'ewallet_number' => $data['ewallet_number'],
                    'ewallet_amount' => $amount,
                ]);
            }, 3);

            return back()->with('success', 'Permintaan saldo e-wallet berhasil diajukan. Poin ditahan sementara dan admin akan memproses pengiriman saldo.');
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        DB::transaction(function () use ($data, $authenticatedUser, $selectedReward) {
            $reward = Reward::query()->whereKey($selectedReward->id)->lockForUpdate()->firstOrFail();
            $member = User::query()->whereKey($authenticatedUser->id)->lockForUpdate()->firstOrFail();

            if ($reward->is_system || ! $reward->is_active) {
                throw ValidationException::withMessages([
                    'reward_id' => 'Hadiah ini sedang tidak tersedia.',
                ]);
            }

            if ($member->role !== 'nasabah' || ! $member->is_active || $member->registration_status !== 'approved') {
                throw ValidationException::withMessages([
                    'reward_id' => 'Akun nasabah tidak aktif. Silakan hubungi petugas bank sampah.',
                ]);
            }

            $quantity = (int) $data['quantity'];

            if ($reward->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok hadiah tidak mencukupi. Silakan kurangi jumlah penukaran.',
                ]);
            }

            $totalPoints = (int) $reward->points_required * $quantity;

            if ($totalPoints > 4_294_967_295) {
                throw ValidationException::withMessages([
                    'quantity' => 'Total poin penukaran melebihi batas pencatatan transaksi.',
                ]);
            }

            if ($member->points_balance < $totalPoints) {
                throw ValidationException::withMessages([
                    'reward_id' => 'Saldo poin tidak mencukupi untuk menukarkan hadiah ini.',
                ]);
            }

            $member->decrement('points_balance', $totalPoints);
            $reward->decrement('stock', $quantity);

            Redemption::create([
                'user_id' => $member->id,
                'reward_id' => $reward->id,
                'quantity' => $quantity,
                'total_points' => $totalPoints,
                'status' => 'pending',
            ]);
        }, 3);

        return back()->with('success', 'Permintaan penukaran berhasil diajukan. Poin dan stok hadiah ditahan sementara menunggu persetujuan petugas.');
    }

    /** Admin memproses status transaksi; penolakan mengembalikan poin dan stok tepat satu kali. */
    public function updateStatus(Request $request, Redemption $redemption)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'completed'])],
        ]);

        DB::transaction(function () use ($redemption, $data) {
            $item = Redemption::query()->whereKey($redemption->id)->lockForUpdate()->firstOrFail();
            $nextStatus = $data['status'];

            if ($item->status === 'pending' && $nextStatus === 'approved') {
                $item->update(['status' => 'approved']);
                return;
            }

            if ($item->status === 'pending' && $nextStatus === 'rejected') {
                $reward = Reward::query()->whereKey($item->reward_id)->lockForUpdate()->firstOrFail();
                $member = User::query()->whereKey($item->user_id)->lockForUpdate()->firstOrFail();

                $member->increment('points_balance', (int) $item->total_points);

                // Hadiah sistem tidak memakai stok, sehingga tidak pernah bertambah/berkurang.
                if (! $reward->is_system) {
                    $reward->increment('stock', (int) $item->quantity);
                }

                $item->update(['status' => 'rejected']);
                return;
            }

            if ($item->status === 'approved' && $nextStatus === 'completed') {
                $item->update(['status' => 'completed']);
                return;
            }

            throw ValidationException::withMessages([
                'status' => 'Perubahan status tidak valid atau transaksi ini sudah diproses.',
            ]);
        }, 3);

        $message = match ($data['status']) {
            'approved' => 'Permintaan penukaran berhasil disetujui. Silakan proses penyerahan hadiah atau transfer e-wallet.',
            'rejected' => 'Permintaan ditolak. Saldo poin nasabah telah dikembalikan.',
            'completed' => 'Penukaran ditandai selesai.',
        };

        return back()->with('success', $message);
    }
}
