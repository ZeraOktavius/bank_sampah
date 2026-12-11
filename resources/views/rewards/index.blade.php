@extends('layouts.app')
@section('title', 'Katalog Hadiah')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Pengelolaan reward</p><h1 class="page-title">Katalog hadiah</h1><p class="page-description">Atur hadiah yang dapat ditukarkan nasabah, kebutuhan poin, dan ketersediaan stok.</p></div><div class="page-actions"><a href="{{ route('rewards.create') }}" class="btn btn-primary">＋ Tambah hadiah</a></div></div>
<div class="stat-grid">
    <article class="stat-card stat-green"><div class="stat-top"><span class="stat-label">Total hadiah</span><span class="stat-icon">🎁</span></div><div class="stat-value">{{ number_format($totalRewards,0,',','.') }}</div><div class="stat-foot">Seluruh hadiah di katalog</div></article>
    <article class="stat-card stat-lime"><div class="stat-top"><span class="stat-label">Hadiah aktif</span><span class="stat-icon">✓</span></div><div class="stat-value">{{ number_format($activeRewards,0,',','.') }}</div><div class="stat-foot">Dapat dilihat nasabah</div></article>
    <article class="stat-card stat-red"><div class="stat-top"><span class="stat-label">Hadiah nonaktif</span><span class="stat-icon">◌</span></div><div class="stat-value">{{ number_format($inactiveRewards,0,',','.') }}</div><div class="stat-foot">Tidak ditampilkan di katalog</div></article>
    <article class="stat-card stat-blue"><div class="stat-top"><span class="stat-label">Total stok</span><span class="stat-icon">▣</span></div><div class="stat-value">{{ number_format($totalStock,0,',','.') }}</div><div class="stat-foot">Akumulasi stok seluruh hadiah</div></article>
</div>
<div class="system-reward-notice">
    <span class="system-reward-lock">♾</span>
    <div><strong>Saldo E-Wallet · Hadiah bawaan sistem</strong><span>Selalu tersedia, tanpa batas stok, dan tidak dapat diedit atau dihapus. Nasabah memilih GoPay, DANA, OVO, atau ShopeePay melalui formulir penukaran.</span></div>
    <span class="badge badge-success">Permanen</span>
</div>
<section class="surface"><div class="toolbar"><div><h2 class="surface-title">Daftar hadiah</h2><p class="surface-subtitle">Informasi hadiah, poin yang dibutuhkan, dan stok saat ini.</p></div><div class="toolbar-right"><label class="search-field"><input type="search" data-table-search="rewardsTable" placeholder="Cari nama hadiah..." aria-label="Cari hadiah"></label></div></div>
<div class="table-wrap"><table class="data-table" id="rewardsTable"><thead><tr><th>Hadiah</th><th>Poin dibutuhkan</th><th>Stok</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead><tbody>
@forelse($rewards as $reward)
<tr data-search-row><td><div style="display:flex;align-items:center;gap:11px"><span class="reward-card-icon" style="width:39px;height:39px;margin:0;flex:none">🎁</span><span class="cell-stack"><strong class="primary-cell">{{ $reward->name }}</strong><span class="muted-cell">{{ $reward->description ?: 'Belum ada deskripsi hadiah.' }}</span></span></div></td><td><strong style="color:#16713a">{{ number_format($reward->points_required,0,',','.') }}</strong><span class="muted-cell"> poin</span></td><td>@if($reward->stock > 0)<span class="badge badge-info">{{ number_format($reward->stock,0,',','.') }} tersedia</span>@else<span class="badge badge-danger">Stok habis</span>@endif</td><td>@if($reward->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-neutral">Nonaktif</span>@endif</td><td><div class="table-actions" style="justify-content:flex-end"><a href="{{ route('rewards.edit',$reward) }}" class="btn btn-secondary btn-sm">Edit</a><form method="POST" action="{{ route('rewards.destroy',$reward) }}" data-confirm="Hapus hadiah {{ $reward->name }}? Hadiah dengan riwayat penukaran tidak dapat dihapus.">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm">Hapus</button></form></div></td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><div class="empty-icon">🎁</div><h3>Belum ada hadiah</h3><p>Tambahkan hadiah agar nasabah dapat menukarkan poin yang dikumpulkan.</p><a href="{{ route('rewards.create') }}" class="btn btn-primary btn-sm">Tambah hadiah</a></div></td></tr>@endforelse
<tr data-search-empty hidden><td colspan="5"><div class="empty-state"><h3>Hadiah tidak ditemukan</h3><p>Coba kata kunci lain.</p></div></td></tr>
</tbody></table></div>
@if($rewards->hasPages())<div class="pagination-wrap">{{ $rewards->links() }}</div>@endif
</section>
@endsection
