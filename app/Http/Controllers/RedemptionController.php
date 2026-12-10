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
    /**
     * Menampilkan riwayat penukaran untuk admin atau nasabah.
     */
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

        // Batas data utama: admin melihat seluruh transaksi, nasabah hanya miliknya.
        $baseQuery = Redemption::query()
            ->with([
                'user:id,name,email',
                'reward:id,name,points_required',
            ]);

        if (!$isAdmin) {
            $baseQuery->where('user_id', $request->user()->id);
        }

        // Ringkasan status tidak berubah ketika pengguna memakai filter tabel.
        $summary = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ];

        $query = clone $baseQuery;

        if (!empty($filters['q'])) {
            $keyword = trim($filters['q']);

            $query->where(function (Builder $builder) use ($keyword, $isAdmin) {
                $builder->whereHas('reward', function (Builder $rewardQuery) use ($keyword) {
                    $rewardQuery->where('name', 'like', "%{$keyword}%");
                });

                if ($isAdmin) {
                    $builder->orWhereHas('user', function (Builder $userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    });
                }
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $redemptions = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('redemptions.index', compact(
            'redemptions',
            'summary',
            'filters',
            'isAdmin'
        ));
    }

    /**
     * Nasabah mengajukan penukaran. Saldo dan stok ditahan saat permintaan dibuat.
     */
    public function store(Request $request)
    {
        $authenticatedUser = $request->user();

        abort_unless(
            $authenticatedUser
                && $authenticatedUser->role === 'nasabah'
                && $authenticatedUser->is_active,
            403,
            'Penukaran hadiah hanya tersedia untuk nasabah aktif.'
        );

        $data = $request->validate([
            'reward_id' => ['required', 'integer', 'exists:rewards,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        DB::transaction(function () use ($data, $authenticatedUser) {
            // Urutan penguncian reward lalu user dibuat konsisten dengan proses pengembalian.
            $reward = Reward::query()
                ->whereKey($data['reward_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $member = User::query()
                ->whereKey($authenticatedUser->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($member->role !== 'nasabah' || !$member->is_active) {
                throw ValidationException::withMessages([
                    'reward_id' => 'Akun nasabah tidak aktif. Silakan hubungi petugas bank sampah.',
                ]);
            }

            if (!$reward->is_active) {
                throw ValidationException::withMessages([
                    'reward_id' => 'Hadiah ini sedang tidak tersedia.',
                ]);
            }

            $quantity = (int) $data['quantity'];

            if ($reward->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok hadiah tidak mencukupi. Silakan kurangi jumlah penukaran.',
                ]);
            }

            $totalPoints = (int) $reward->points_required * $quantity;

            // Kolom total_points pada database menggunakan unsignedInteger.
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

        return back()->with('success', 'Permintaan penukaran berhasil diajukan. Poin dan stok hadiah telah ditahan sementara menunggu persetujuan petugas.');
    }

    /**
     * Admin memproses status:
     * pending -> approved atau rejected
     * approved -> completed
     * Penolakan mengembalikan poin dan stok tepat satu kali.
     */
    public function updateStatus(Request $request, Redemption $redemption)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'completed'])],
        ]);

        DB::transaction(function () use ($redemption, $data) {
            $item = Redemption::query()
                ->whereKey($redemption->id)
                ->lockForUpdate()
                ->firstOrFail();

            $nextStatus = $data['status'];

            if ($item->status === 'pending' && $nextStatus === 'approved') {
                $item->update(['status' => 'approved']);
                return;
            }

            if ($item->status === 'pending' && $nextStatus === 'rejected') {
                // Kunci reward lalu user sebelum mengembalikan stok dan saldo.
                $reward = Reward::query()
                    ->whereKey($item->reward_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $member = User::query()
                    ->whereKey($item->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $member->increment('points_balance', (int) $item->total_points);
                $reward->increment('stock', (int) $item->quantity);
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
            'approved' => 'Permintaan penukaran berhasil disetujui.',
            'rejected' => 'Permintaan ditolak. Saldo poin dan stok hadiah telah dikembalikan.',
            'completed' => 'Penukaran ditandai selesai.',
        };

        return back()->with('success', $message);
    }
}
