<?php

namespace App\Http\Controllers;

use App\Models\User;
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
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'nasabah';
        $data['is_active'] = true;
        $data['registration_status'] = 'approved';

        User::create($data);

        return to_route('members.index')->with('success', 'Nasabah berhasil ditambahkan. Akun sudah aktif.');
    }

    public function edit(User $member)
    {
        abort_unless($member->role === 'nasabah', 404);

        return view('members.form', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        abort_unless($member->role === 'nasabah', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($member->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'min:8'],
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
