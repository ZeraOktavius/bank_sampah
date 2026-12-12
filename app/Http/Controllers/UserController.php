<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\IndonesianPhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $members = User::where('role', 'nasabah')
            ->orderByRaw("CASE WHEN registration_status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15);

        $pendingCount = User::where('role', 'nasabah')
            ->where('registration_status', 'pending')
            ->count();

        return view('members.index', compact('members', 'pendingCount'));
    }

    public function create()
    {
        return view('members.form', ['member' => new User()]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => IndonesianPhoneNumber::normalize($request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^08[0-9]{7,11}$/', 'unique:users,phone'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'phone.regex' => 'Masukkan nomor HP Indonesia yang valid, misalnya 081234567890.',
            'phone.unique' => 'Nomor HP ini sudah digunakan oleh akun lain.',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'nasabah';
        $data['points_balance'] = 0;
        // Pendaftaran melalui formulir admin dilakukan secara langsung di kantor.
        // Pemeriksaan data dilakukan petugas sebelum formulir disimpan, sehingga akun
        // langsung berstatus disetujui dan aktif setelah berhasil dibuat.
        $data['is_active'] = true;
        $data['registration_status'] = 'approved';

        User::create($data);

        return to_route('members.index')->with('success', 'Nasabah berhasil didaftarkan. Akun langsung aktif dan dapat digunakan untuk login.');
    }

    public function edit(User $member)
    {
        abort_unless($member->role === 'nasabah', 404);

        return view('members.form', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        abort_unless($member->role === 'nasabah', 404);

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => IndonesianPhoneNumber::normalize($request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($member->id)],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^08[0-9]{7,11}$/',
                Rule::unique('users', 'phone')->ignore($member->id),
            ],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'phone.regex' => 'Masukkan nomor HP Indonesia yang valid, misalnya 081234567890.',
            'phone.unique' => 'Nomor HP ini sudah digunakan oleh akun lain.',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $member->update($data);

        return to_route('members.index')->with('success', 'Data nasabah berhasil diperbarui.');
    }

    public function reviewRegistration(Request $request, User $member)
    {
        abort_unless($member->role === 'nasabah', 404);

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        if ($member->registration_status !== 'pending') {
            return back()->withErrors([
                'registration' => 'Pendaftaran ini sudah pernah diproses.',
            ]);
        }

        if ($data['status'] === 'approved') {
            $member->update([
                'registration_status' => 'approved',
                'is_active' => true,
            ]);

            return to_route('members.index')->with('success', 'Pendaftaran ' . $member->name . ' disetujui. Akun sekarang dapat digunakan untuk login.');
        }

        $member->update([
            'registration_status' => 'rejected',
            'is_active' => false,
        ]);

        return to_route('members.index')->with('success', 'Pendaftaran ' . $member->name . ' ditolak.');
    }

    public function toggleStatus(User $member)
    {
        abort_unless($member->role === 'nasabah', 404);

        if ($member->registration_status !== 'approved') {
            return back()->withErrors([
                'registration' => 'Pendaftaran yang belum disetujui harus diproses melalui tombol Setujui atau Tolak.',
            ]);
        }

        $member->update(['is_active' => ! $member->is_active]);
        $status = $member->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return to_route('members.index')->with('success', "Akun nasabah berhasil {$status}.");
    }

    public function destroy(User $member)
    {
        abort_unless($member->role === 'nasabah', 404);

        if ($member->deposits()->exists() || $member->redemptions()->exists()) {
            return back()->withErrors([
                'delete' => 'Nasabah memiliki riwayat transaksi dan tidak dapat dihapus.',
            ]);
        }

        $member->delete();

        return back()->with('success', 'Nasabah berhasil dihapus.');
    }
}
