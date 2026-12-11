<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // Redirect ke Google
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    // Callback setelah autentikasi Google
    public function callback()
    {
        try {

            $googleUser = Socialite::driver('google')->user();

            // Periksa email Google
            $email = $googleUser->getEmail();

            if (!$email) {
                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Email Google tidak ditemukan.'
                    ]);
            }

            // Periksa status verifikasi email
            $verified = $googleUser->user['email_verified']
                ?? $googleUser->user['verified_email']
                ?? false;

            if (!filter_var($verified, FILTER_VALIDATE_BOOLEAN)) {
                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Email Google belum terverifikasi.'
                    ]);
            }

            // Cari akun yang sudah didaftarkan admin
            $user = User::where('email', $email)->first();

            // Tolak jika akun belum terdaftar
            if (!$user) {
                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Email belum terdaftar. Hubungi admin.'
                    ]);
            }

            // Akun yang mendaftar online harus menunggu persetujuan admin.
            if ($user->registration_status === 'pending') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Pendaftaran akunmu masih menunggu persetujuan admin.',
                ]);
            }

            if ($user->registration_status === 'rejected') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Pendaftaran akunmu belum disetujui. Silakan hubungi admin.',
                ]);
            }

            // Tolak akun nonaktif.
            if (!$user->is_active) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan.',
                ]);
            }

            // Login pengguna
            Auth::login($user);

            request()->session()->regenerate();

            return redirect()->intended(route('dashboard'));

        } catch (\Exception $e) {

            report($e);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Login Google gagal. Silakan coba lagi.'
                ]);
        }
    }
}