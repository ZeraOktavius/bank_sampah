<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['is_active'] = true;
        $credentials['registration_status'] = 'approved';

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            $account = User::where('email', $request->input('email'))->first();

            // Beri petunjuk khusus hanya jika password benar, tanpa membocorkan status akun ke pihak lain.
            if ($account && Hash::check($request->input('password'), $account->password)) {
                $message = match ($account->registration_status) {
                    'pending' => 'Pendaftaran akunmu masih menunggu persetujuan admin. Silakan coba masuk kembali setelah disetujui.',
                    'rejected' => 'Pendaftaran akunmu belum disetujui. Silakan hubungi admin bank sampah untuk informasi lebih lanjut.',
                    default => 'Akun Anda sedang dinonaktifkan. Silakan hubungi petugas bank sampah.',
                };

                return back()->withErrors(['email' => $message])->onlyInput('email');
            }

            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
