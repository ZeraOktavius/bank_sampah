@extends('layouts.app')
@section('title', $reward->exists ? 'Edit Hadiah' : 'Tambah Hadiah')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Pengelolaan reward</p><h1 class="page-title">{{ $reward->exists ? 'Edit informasi hadiah' : 'Tambah hadiah baru' }}</h1><p class="page-description">Atur nama hadiah, deskripsi, jumlah poin, dan stok yang tersedia.</p></div><div class="page-actions"><a href="{{ route('rewards.index') }}" class="btn btn-secondary">← Kembali</a></div></div>
<section class="surface form-card"><div class="form-intro"><span class="form-intro-icon">🎁</span><span><h2>Detail hadiah</h2><p>Pastikan nilai poin dan stok sudah sesuai.</p></span></div>
<form method="POST" action="{{ $reward->exists ? route('rewards.update',$reward) : route('rewards.store') }}">@csrf @if($reward->exists)@method('PUT')@endif
<div class="form-body"><div class="form-grid">
    <div class="field field-full"><label for="name">Nama hadiah <span>*</span></label><input class="control" id="name" name="name" value="{{ old('name',$reward->name) }}" placeholder="Contoh: Voucher belanja" maxlength="255" required>@error('name')<small class="field-hint" style="color:#b42323">{{ $message }}</small>@enderror</div>
    <div class="field field-full"><label for="description">Deskripsi hadiah</label><textarea class="control control-textarea" id="description" name="description" placeholder="Jelaskan isi atau ketentuan hadiah...">{{ old('description',$reward->description) }}</textarea></div>
    <div class="field"><label for="points_required">Poin yang dibutuhkan <span>*</span></label><input class="control" id="points_required" name="points_required" type="number" min="1" step="1" value="{{ old('points_required',$reward->points_required) }}" placeholder="Contoh: 500" required><small class="field-hint">Jumlah poin untuk menukar satu item.</small></div>
    <div class="field"><label for="stock">Stok tersedia <span>*</span></label><input class="control" id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock',$reward->stock ?? 0) }}" placeholder="Contoh: 10" required><small class="field-hint">Isi 0 jika hadiah sedang tidak tersedia.</small></div>
    <div class="field field-full"><div class="toggle-row"><div class="toggle-copy"><strong>Aktifkan hadiah</strong><span>Hadiah aktif dapat ditampilkan pada katalog nasabah jika stok tersedia.</span></div><label class="switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$reward->is_active ?? true))><span></span></label></div></div>
</div><div class="form-footer"><a href="{{ route('rewards.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">{{ $reward->exists ? 'Simpan perubahan' : 'Simpan hadiah' }} →</button></div></div>
</form></section>
@endsection
