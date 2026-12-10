@extends('layouts.app')
@section('title', 'Catat Setoran')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Operasional bank sampah</p><h1 class="page-title">Catat setoran sampah</h1><p class="page-description">Masukkan data setoran dengan teliti. Poin akan dihitung otomatis berdasarkan jenis dan berat sampah.</p></div><div class="page-actions"><a href="{{ route('deposits.index') }}" class="btn btn-secondary">← Riwayat setoran</a></div></div>
<div class="content-grid" style="align-items:start">
<section class="surface form-card" style="max-width:none">
    <div class="form-intro"><span class="form-intro-icon">♻</span><span><h2>Informasi transaksi setoran</h2><p>Pastikan nasabah dan jenis sampah sudah sesuai.</p></span></div>
    <form method="POST" action="{{ route('deposits.store') }}">
        @csrf
        <div class="form-body"><div class="form-grid">
            <div class="field field-full"><label for="user_id">Pilih nasabah <span>*</span></label><select class="control" id="user_id" name="user_id" required><option value="">Pilih nasabah terdaftar</option>@foreach($members as $member)<option value="{{ $member->id }}" @selected(old('user_id')==$member->id)>{{ $member->name }} — {{ $member->email }}</option>@endforeach</select><small class="field-hint">Hanya nasabah yang terdaftar dalam sistem.</small></div>
            <div class="field field-full"><label for="waste_type_id">Jenis sampah <span>*</span></label><select class="control" id="waste_type_id" name="waste_type_id" data-waste-type-select required><option value="">Pilih jenis sampah</option>@foreach($wasteTypes as $wasteType)<option value="{{ $wasteType->id }}" data-points-per-kg="{{ $wasteType->points_per_kg }}" @selected(old('waste_type_id')==$wasteType->id)>{{ $wasteType->name }} — {{ number_format((float)$wasteType->points_per_kg,2,',','.') }} poin/kg</option>@endforeach</select><small class="field-hint" data-rate-preview>Pilih jenis sampah untuk melihat nilai poin.</small></div>
            <div class="field"><label for="weight_kg">Berat sampah (kg) <span>*</span></label><input class="control" id="weight_kg" name="weight_kg" type="number" step="0.01" min="0.01" value="{{ old('weight_kg') }}" placeholder="Contoh: 2.50" data-weight-input required></div>
            <div class="field"><label for="deposited_at">Tanggal setoran <span>*</span></label><input class="control" id="deposited_at" name="deposited_at" type="date" value="{{ old('deposited_at',date('Y-m-d')) }}" required></div>
            <div class="field field-full"><label for="notes">Catatan tambahan</label><textarea class="control control-textarea" id="notes" name="notes" placeholder="Contoh: kondisi sampah, hasil penimbangan, atau catatan lain...">{{ old('notes') }}</textarea></div>
        </div>
        <div class="form-footer"><a href="{{ route('deposits.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan setoran →</button></div></div>
    </form>
</section>
<aside class="stack">
    <div class="surface" style="padding:22px">
        <p class="eyebrow">Kalkulasi otomatis</p><h2 class="surface-title" style="font-size:17px">Estimasi poin</h2><p class="page-description">Perkiraan poin berdasarkan nilai jenis sampah dan berat yang dimasukkan.</p>
        <div style="margin:20px 0;padding:21px;border-radius:17px;background:linear-gradient(135deg,#0d5132,#1b8748);color:#fff"><div style="color:#d1ebd8;font-size:10px;font-weight:700">NASABAH AKAN MENDAPAT</div><div style="margin-top:9px;font:800 35px 'Plus Jakarta Sans',sans-serif;letter-spacing:-.06em"><span data-points-preview>0</span> <small style="font:700 12px 'DM Sans',sans-serif;letter-spacing:0">poin</small></div><div style="margin-top:7px;color:#c5e4cd;font-size:10px">Nilai akhir mengikuti perhitungan server.</div></div>
        <div class="notice"><span class="notice-icon">💡</span><span>Rumus: berat (kg) × poin per kg. Hasil poin dibulatkan ke bawah ke bilangan bulat.</span></div>
    </div>
    <div class="surface" style="padding:20px"><h3 class="surface-title">Sebelum menyimpan</h3><div class="stack" style="gap:11px;margin-top:14px"><div style="display:flex;gap:9px;color:#6e8074;font-size:11px"><span>✓</span>Pastikan nasabah yang dipilih benar.</div><div style="display:flex;gap:9px;color:#6e8074;font-size:11px"><span>✓</span>Periksa kembali berat hasil timbangan.</div><div style="display:flex;gap:9px;color:#6e8074;font-size:11px"><span>✓</span>Pilih jenis sampah yang sesuai kategorinya.</div></div></div>
</aside>
</div>
@endsection
