<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\IndonesianPhoneNumber;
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
        // Email dibuat konsisten dan nomor HP disimpan dalam format 08xxxxxxxxxx.
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => IndonesianPhoneNumber::normalize($request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^08[0-9]{7,11}$/',
                'unique:users,phone',
            ],
            'address' => ['required', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'phone.regex' => 'Masukkan nomor HP Indonesia yang valid, misalnya 081234567890 atau +6281234567890.',
            'phone.unique' => 'Nomor HP ini sudah terdaftar. Silakan gunakan nomor HP lain.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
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
