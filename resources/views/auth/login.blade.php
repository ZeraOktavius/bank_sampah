@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="auth-grid">
    <section class="auth-story">
        <div class="auth-story-content">
            <span class="auth-story-kicker">♻ Gerakan kecil, perubahan besar</span>
            <h1>Ubah sampah jadi manfaat.</h1>
            <p>Bank Sampah Digital membantu proses pengelolaan sampah lebih praktis, transparan, dan memberi nilai bagi setiap kontribusi.</p>
            <div class="auth-feature-list">
                <div class="auth-feature"><span>♧</span><span>Setoran tercatat rapi</span></div>
                <div class="auth-feature"><span>✧</span><span>Poin terhitung otomatis</span></div>
                <div class="auth-feature"><span>🎁</span><span>Hadiah bisa ditukarkan</span></div>
                <div class="auth-feature"><span>🌱</span><span>Dampak untuk lingkungan</span></div>
            </div>
        </div>
        <div class="auth-story-foot">Bersama membangun kebiasaan memilah yang lebih baik.</div>
    </section>
    <section class="auth-panel">
        <p class="eyebrow">Selamat datang kembali</p>
        <h2>Masuk ke akunmu</h2>
        <p>Gunakan akun yang telah terdaftar untuk melanjutkan ke dashboard Bank Sampah Digital.</p>
        <form method="POST" action="{{ route('login.store') }}" class="auth-form">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required autofocus>
            </label>
            <label>Password
                <span class="password-field">
                    <input type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required data-password-input>
                    <button type="button" class="password-toggle" data-password-toggle aria-label="Tampilkan password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </span>
            </label>
            <label class="auth-remember" for="remember">
                <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Ingat saya di perangkat ini</span>
            </label>
            <button type="submit" class="auth-submit">Masuk ke dashboard <span aria-hidden="true">→</span></button>
        </form>
        <div class="auth-divider">atau lanjutkan dengan</div>
        <a href="{{ route('google.redirect') }}" class="google-button">
            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6C44.4 37.96 46.98 31.82 46.98 24.55z"/><path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.12.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.52 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.8l-7.73-6c-2.15 1.45-4.9 2.3-8.17 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
            Masuk dengan Google
        </a>
        <div class="auth-register-cta">
            <div class="auth-register-copy">
                <span class="auth-register-icon" aria-hidden="true">♻</span>
                <div>
                    <strong>Belum punya akun nasabah?</strong>
                    <p>Daftar online gratis. Akun aktif setelah disetujui admin.</p>
                </div>
            </div>
            <a href="{{ route('register') }}" class="auth-register-link">
                Daftar sekarang <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>
</div>
@endsection
