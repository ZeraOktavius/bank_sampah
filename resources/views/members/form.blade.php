@extends('layouts.app')
@section('title', $member->exists ? 'Edit Nasabah' : 'Tambah Nasabah')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Manajemen anggota</p>
        <h1 class="page-title">{{ $member->exists ? 'Perbarui data nasabah' : 'Tambah nasabah baru' }}</h1>
        <p class="page-description">{{ $member->exists ? 'Perbarui informasi profil nasabah. Kosongkan password jika tidak ingin mengubahnya.' : 'Formulir ini digunakan petugas/admin untuk mendaftarkan calon nasabah yang datang langsung ke kantor. Setelah data diperiksa dan disimpan, akun langsung aktif.' }}</p>
    </div>
    <div class="page-actions"><a href="{{ route('members.index') }}" class="btn btn-secondary">← Kembali</a></div>
</div>

<section class="surface form-card">
    <div class="form-intro">
        <span class="form-intro-icon" aria-hidden="true">♙</span>
        <span><h2>Informasi nasabah</h2><p>Untuk pendaftaran langsung di kantor. Kolom bertanda * wajib diisi.</p></span>
    </div>
    @unless($member->exists)
        <div class="registration-admin-alert" style="margin-bottom:16px">
            <span class="registration-admin-alert-icon">ℹ</span>
            <div><strong>Pendaftaran langsung di kantor</strong><span>Pastikan data calon nasabah sudah diperiksa sebelum menyimpan. Setelah berhasil disimpan, akun otomatis berstatus disetujui dan aktif sehingga nasabah dapat langsung login menggunakan email dan password awal.</span></div>
        </div>
    @endunless
    <form method="POST" action="{{ $member->exists ? route('members.update', $member) : route('members.store') }}">
        @csrf
        @if($member->exists) @method('PUT') @endif
        <div class="form-body">
            <div class="form-grid">
                <div class="field field-full">
                    <label for="name">Nama lengkap <span>*</span></label>
                    <input class="control" id="name" name="name" value="{{ old('name', $member->name) }}" placeholder="Masukkan nama lengkap" maxlength="255" autocomplete="name" required>
                    @error('name')<small class="field-hint field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="email">Alamat email <span>*</span></label>
                    <input class="control" id="email" type="email" name="email" value="{{ old('email', $member->email) }}" placeholder="nama@email.com" autocomplete="email" required>
                    @error('email')<small class="field-hint field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="phone">Nomor telepon</label>
                    <input class="control" id="phone" name="phone" value="{{ old('phone', $member->phone) }}" placeholder="08xxxxxxxxxx" maxlength="20" autocomplete="tel">
                    @error('phone')<small class="field-hint field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field field-full">
                    <label for="address">Alamat / Lokasi nasabah</label>
                    <textarea class="control control-textarea" id="address" name="address" rows="4" autocomplete="street-address" placeholder="Contoh: Jl. Kalimantan No. 10, RT 02/RW 03, Kelurahan Sumbersari, Kecamatan Sumbersari, Kabupaten Jember">{{ old('address', $member->address) }}</textarea>
                    <small class="field-hint">Isi alamat tempat tinggal secara jelas, mulai dari nama jalan, RT/RW, kelurahan, kecamatan, hingga kota/kabupaten. Alamat ini akan tampil pada daftar nasabah dan dapat dibuka melalui Google Maps.</small>
                    @error('address')<small class="field-hint field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field field-full">
                    <label for="password">{{ $member->exists ? 'Password baru' : 'Password awal' }} @unless($member->exists)<span>*</span>@endunless</label>
                    <span class="password-field admin-password-field">
                        <input class="control" id="password" type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" data-password-input {{ $member->exists ? '' : 'required' }}>
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Tampilkan password" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                    </span>
                    <small class="field-hint">{{ $member->exists ? 'Kosongkan jika password tidak ingin diubah.' : 'Berikan password awal kepada nasabah secara aman.' }}</small>
                    @error('password')<small class="field-hint field-error">{{ $message }}</small>@enderror
                </div>
            </div>

            <div class="notice" style="margin-top:20px">
                <span class="notice-icon">🛡</span>
                <span>Role akun dan saldo poin dikelola oleh sistem. Form ini tidak mengubah hak akses maupun saldo nasabah.</span>
            </div>

            <div class="form-footer">
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">{{ $member->exists ? 'Simpan perubahan' : 'Buat akun nasabah' }} →</button>
            </div>
        </div>
    </form>
</section>
@endsection
