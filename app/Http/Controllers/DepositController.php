<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DepositController extends Controller
{
    /** Menampilkan riwayat setoran dengan pencarian dan filter tanggal. */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => [
                'nullable',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    $from = $request->input('from');

                    if ($value && $from && strtotime((string) $value) < strtotime((string) $from)) {
                        $fail('Tanggal akhir tidak boleh lebih awal daripada tanggal awal.');
                    }
                },
            ],
        ]);

        $query = Deposit::query()->with(['user', 'wasteType.category']);

        if (!empty($filters['q'])) {
            $keyword = trim($filters['q']);
            $query->where(function (Builder $builder) use ($keyword) {
                $builder
                    ->whereHas('user', function (Builder $userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('wasteType', function (Builder $wasteQuery) use ($keyword) {
                        $wasteQuery->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        if (!empty($filters['from'])) {
            $query->whereDate('deposited_at', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('deposited_at', '<=', $filters['to']);
        }

        $summary = [
            'transactions' => (clone $query)->count(),
            'weight' => (float) (clone $query)->sum('weight_kg'),
            'points' => (int) (clone $query)->sum('total_points'),
        ];

        $deposits = $query
            ->latest('deposited_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('deposits.index', compact('deposits', 'summary', 'filters'));
    }

    /** Menampilkan form pencatatan setoran. */
    public function create()
    {
        $members = User::query()
            ->where('role', 'nasabah')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Jenis sampah hanya dapat disetor jika jenis dan kategorinya aktif.
        $wasteTypes = WasteType::query()
            ->with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->orderBy('name')
            ->get();

        return view('deposits.create', compact('members', 'wasteTypes'));
    }

    /** Menyimpan setoran dan menambahkan poin secara atomik. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'nasabah')
                    ->where('is_active', true)),
            ],
            'waste_type_id' => [
                'required',
                Rule::exists('waste_types', 'id')->where(fn ($query) => $query
                    ->where('is_active', true)),
            ],
            'weight_kg' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:1000000'],
            'deposited_at' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'user_id.exists' => 'Pilih nasabah yang masih aktif.',
            'waste_type_id.exists' => 'Pilih jenis sampah yang masih aktif.',
            'weight_kg.decimal' => 'Berat sampah maksimal menggunakan dua angka di belakang koma.',
            'deposited_at.before_or_equal' => 'Tanggal setoran tidak boleh melebihi hari ini.',
        ]);

        $result = DB::transaction(function () use ($data) {
            $member = User::query()
                ->whereKey($data['user_id'])
                ->where('role', 'nasabah')
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$member) {
                throw ValidationException::withMessages([
                    'user_id' => 'Nasabah tidak ditemukan atau sudah dinonaktifkan. Silakan muat ulang form.',
                ]);
            }

            $wasteType = WasteType::query()
                ->with('category')
                ->whereKey($data['waste_type_id'])
                ->where('is_active', true)
                ->whereHas('category', fn ($query) => $query->where('is_active', true))
                ->lockForUpdate()
                ->first();

            if (!$wasteType) {
                throw ValidationException::withMessages([
                    'waste_type_id' => 'Jenis sampah atau kategorinya sudah dinonaktifkan. Silakan muat ulang form.',
                ]);
            }

            // Ubah kedua nilai desimal menjadi satuan perseratus agar perhitungan
            // poin tidak bergantung pada pembulatan floating point.
            $weightHundredths = (int) round(((float) $data['weight_kg']) * 100);
            $pointsPerKgHundredths = (int) round(((float) $wasteType->points_per_kg) * 100);
            $points = intdiv($weightHundredths * $pointsPerKgHundredths, 10000);

            // deposits.total_points bertipe DECIMAL(12,2), sehingga poin bulat
            // maksimal yang aman disimpan adalah 9.999.999.999.
            if ($points > 9_999_999_999) {
                throw ValidationException::withMessages([
                    'weight_kg' => 'Hasil perhitungan poin melebihi batas penyimpanan. Periksa berat atau nilai poin per kilogram.',
                ]);
            }

            $currentBalance = (int) $member->points_balance;
            if ($points > 0 && $currentBalance > PHP_INT_MAX - $points) {
                throw ValidationException::withMessages([
                    'weight_kg' => 'Saldo poin nasabah akan melebihi batas sistem.',
                ]);
            }

            $deposit = Deposit::create([
                'user_id' => $member->id,
                'waste_type_id' => $wasteType->id,
                'weight_kg' => $data['weight_kg'],
                'total_points' => $points,
                'deposited_at' => $data['deposited_at'],
                'notes' => $data['notes'] ?? null,
            ]);

            if ($points > 0) {
                $member->increment('points_balance', $points);
            }

            return [
                'deposit_id' => $deposit->id,
                'points' => $points,
                'member_name' => $member->name,
            ];
        }, 3);

        return to_route('deposits.index')->with(
            'success',
            'Setoran berhasil dicatat untuk ' . $result['member_name'] . '. Poin diperoleh: ' . number_format($result['points'], 0, ',', '.') . ' poin.'
        );
    }
}
