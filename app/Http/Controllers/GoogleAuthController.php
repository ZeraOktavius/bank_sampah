<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Pastikan email Google sudah terverifikasi
            if (!$googleUser->getEmail() || !$googleUser->user['verified_email']) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Email Google belum terverifikasi.']);
            }

            // Cari akun yang sudah didaftarkan admin
            $user = User::where('email', $googleUser->getEmail())
                ->first();

            // Tolak jika akun tidak ditemukan
            if (!$user) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Email belum terdaftar. Hubungi admin.']);
            }

            // Tolak jika akun dinonaktifkan
            if (!$user->is_active) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan.']);
            }

            // Login menggunakan akun yang sudah ada
            Auth::login($user);
            request()->session()->regenerate();

            return redirect()->intended(route('dashboard'));

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Login Google gagal. Silakan coba lagi.']);
        }
    }
}
