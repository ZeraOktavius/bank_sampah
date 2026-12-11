<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:\\+?62|0)8[0-9]{7,11}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.regex' => 'Masukkan nomor HP Indonesia yang valid, misalnya 081234567890.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'],
            'address' => $data['address'],
            'password' => Hash::make($data['password']),
            'role' => 'nasabah',
            'points_balance' => 0,
            'is_active' => false,
            'registration_status' => 'pending',
        ]);

        return to_route('login')->with(
            'success',
            'Pendaftaran berhasil dikirim. Akun kamu sedang menunggu persetujuan admin. Kamu baru bisa masuk setelah akun disetujui.'
        );
    }
}
