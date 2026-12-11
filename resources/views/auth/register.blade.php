@extends('layouts.app')
@section('title', 'Daftar Nasabah')
@section('content')
<div class="auth-grid register-grid">
    <section class="auth-story">
        <div class="auth-story-content">
            <span class="auth-story-kicker">🌱 Gabung gerakan baik</span>
            <h1>Mulai langkah kecil untuk bumi yang lebih bersih.</h1>
            <p>Daftarkan dirimu sebagai nasabah Bank Sampah Digital. Setelah admin memeriksa data, kamu dapat masuk untuk melihat poin, riwayat setoran, dan hadiah.</p>
            <div class="auth-feature-list">
                <div class="auth-feature"><span>01</span><span>Isi data diri dengan benar</span></div>
                <div class="auth-feature"><span>02</span><span>Tunggu persetujuan admin</span></div>
                <div class="auth-feature"><span>03</span><span>Mulai kumpulkan poin</span></div>
            </div>
        </div>
        <div class="auth-story-foot">Akun akan aktif setelah disetujui petugas bank sampah.</div>
    </section>

    <section class="auth-panel register-panel">
        <p class="eyebrow">Pendaftaran nasabah baru</p>
        <h2>Buat akun nasabah</h2>
        <p>Lengkapi informasi berikut. Pastikan nomor HP dan alamat dapat dihubungi.</p>

        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf
            <label>Nama lengkap
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai identitas" autocomplete="name" maxlength="255" required>
            </label>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" maxlength="255" required>
            </label>
            <label>Nomor HP / WhatsApp
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="081234567890" autocomplete="tel" maxlength="20" required>
            </label>
            <label>Alamat lengkap
                <textarea name="address" class="auth-textarea" rows="3" placeholder="Nama jalan, RT/RW, kelurahan, kecamatan, kabupaten/kota" autocomplete="street-address" maxlength="1000" required>{{ old('address') }}</textarea>
            </label>
            <label>Password
                <span class="password-field">
                    <input type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required data-password-input>
                    <button type="button" class="password-toggle" data-password-toggle aria-label="Tampilkan password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </span>
            </label>
            <label>Konfirmasi password
                <span class="password-field">
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" required data-password-input>
                    <button type="button" class="password-toggle" data-password-toggle aria-label="Tampilkan password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </span>
            </label>
            <div class="registration-warning"><strong>Perlu persetujuan admin</strong><span>Setelah formulir dikirim, akunmu berstatus menunggu. Kamu belum bisa login sampai admin menyetujui pendaftaran.</span></div>
            <button type="submit" class="auth-submit">Kirim pendaftaran <span aria-hidden="true">→</span></button>
        </form>
        <div class="auth-note">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>.</div>
    </section>
</div>
@endsection
