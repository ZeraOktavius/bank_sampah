@extends('layouts.app')
@section('title', 'Data Nasabah')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Manajemen anggota</p>
        <h1 class="page-title">Data nasabah</h1>
        <p class="page-description">Kelola profil, lokasi, akses akun, dan informasi poin setiap nasabah.</p>
    </div>
    <div class="page-actions"><a href="{{ route('members.create') }}" class="btn btn-primary">＋ Tambah nasabah</a></div>
</div>

<div class="stat-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));max-width:620px">
    <article class="stat-card stat-green">
        <div class="stat-top"><span class="stat-label">Total nasabah terdaftar</span><span class="stat-icon" aria-hidden="true"><svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span></div>
        <div class="stat-value">{{ number_format($members->total(), 0, ',', '.') }}</div>
        <div class="stat-foot">Jumlah seluruh akun nasabah</div>
    </article>
    <article class="stat-card stat-blue">
        <div class="stat-top"><span class="stat-label">Data pada halaman ini</span><span class="stat-icon" aria-hidden="true"><svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg></span></div>
        <div class="stat-value">{{ $members->count() }}</div>
        <div class="stat-foot">Ditampilkan dari {{ $members->total() }} data</div>
    </article>
</div>

<section class="surface">
    <div class="toolbar">
        <div class="toolbar-left">
            <div><h2 class="surface-title">Daftar nasabah</h2><p class="surface-subtitle">Informasi kontak dan lokasi tersimpan pada setiap profil.</p></div>
        </div>
        <div class="toolbar-right">
            <label class="search-field"><input type="search" placeholder="Cari nama, email, telepon, alamat..." aria-label="Cari nasabah" data-table-search="membersTable"></label>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="membersTable">
            <thead>
                <tr><th>Nasabah</th><th>Kontak</th><th>Alamat / Lokasi</th><th>Saldo poin</th><th>Status akun</th><th style="text-align:right">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    <tr data-search-row>
                        <td>
                            <div class="member-identity">
                                <span class="avatar">{{ strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                                <span class="cell-stack"><strong class="primary-cell">{{ $member->name }}</strong><span class="muted-cell">ID #{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</span></span>
                            </div>
                        </td>
                        <td><div class="cell-stack"><span>{{ $member->email }}</span><span class="muted-cell">{{ $member->phone ?: 'Nomor belum diisi' }}</span></div></td>
                        <td>
                            @if($member->address)
                                <div class="member-address-cell">
                                    <span class="member-address-text">{{ $member->address }}</span>
                                    <a class="member-map-link" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($member->address) }}" target="_blank" rel="noopener noreferrer" aria-label="Buka lokasi {{ $member->name }} di Google Maps">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                        Lihat peta
                                    </a>
                                </div>
                            @else
                                <span class="member-address-empty">Alamat belum diisi</span>
                            @endif
                        </td>
                        <td><strong class="member-points">{{ number_format((int) $member->points_balance, 0, ',', '.') }}</strong><span class="muted-cell"> poin</span></td>
                        <td>@if($member->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                        <td>
                            <div class="table-actions" style="justify-content:flex-end">
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('members.toggle-status', $member) }}" data-confirm="Yakin ingin {{ $member->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun ini?">
                                    @csrf @method('PATCH')
                                    <button class="btn {{ $member->is_active ? 'btn-danger' : 'btn-soft' }} btn-sm" type="submit">{{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('members.destroy', $member) }}" data-confirm="Hapus akun nasabah ini? Akun dengan riwayat transaksi tidak dapat dihapus.">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-secondary btn-sm" type="submit" aria-label="Hapus nasabah">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">♙</div><h3>Belum ada nasabah</h3><p>Tambahkan nasabah agar petugas dapat mulai mencatat setoran.</p><a href="{{ route('members.create') }}" class="btn btn-primary btn-sm">Tambah nasabah</a></div></td></tr>
                @endforelse
                <tr data-search-empty hidden><td colspan="6"><div class="empty-state"><h3>Data tidak ditemukan</h3><p>Coba kata kunci lain untuk mencari nasabah.</p></div></td></tr>
            </tbody>
        </table>
    </div>
    @if($members->hasPages())<div class="pagination-wrap">{{ $members->links() }}</div>@endif
</section>
@endsection
