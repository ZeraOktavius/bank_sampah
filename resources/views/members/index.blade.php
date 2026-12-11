@extends('layouts.app')
@section('title', 'Data Nasabah')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Manajemen anggota</p>
        <h1 class="page-title">Data nasabah</h1>
        <p class="page-description">Kelola profil, lokasi, akses akun, dan persetujuan pendaftaran nasabah.</p>
    </div>
    <div class="page-actions"><a href="{{ route('members.create') }}" class="btn btn-primary">＋ Tambah nasabah</a></div>
</div>

@if($pendingCount > 0)
    <div class="registration-admin-alert">
        <span class="registration-admin-alert-icon">⏳</span>
        <div><strong>{{ number_format($pendingCount, 0, ',', '.') }} pendaftaran menunggu persetujuan</strong><span>Periksa data calon nasabah, lalu pilih Setujui atau Tolak. Akun baru bisa digunakan setelah disetujui.</span></div>
    </div>
@endif

<div class="stat-grid member-admin-stats">
    <article class="stat-card stat-green">
        <div class="stat-top"><span class="stat-label">Total nasabah</span><span class="stat-icon" aria-hidden="true">♙</span></div>
        <div class="stat-value">{{ number_format($members->total(), 0, ',', '.') }}</div>
        <div class="stat-foot">Seluruh akun nasabah</div>
    </article>
    <article class="stat-card stat-amber">
        <div class="stat-top"><span class="stat-label">Menunggu persetujuan</span><span class="stat-icon" aria-hidden="true">◷</span></div>
        <div class="stat-value">{{ number_format($pendingCount, 0, ',', '.') }}</div>
        <div class="stat-foot">Pendaftaran online baru</div>
    </article>
    <article class="stat-card stat-blue">
        <div class="stat-top"><span class="stat-label">Data pada halaman ini</span><span class="stat-icon" aria-hidden="true">▤</span></div>
        <div class="stat-value">{{ $members->count() }}</div>
        <div class="stat-foot">Dari {{ number_format($members->total(), 0, ',', '.') }} data</div>
    </article>
</div>

<section class="surface">
    <div class="toolbar">
        <div class="toolbar-left"><div><h2 class="surface-title">Daftar nasabah</h2><p class="surface-subtitle">Pendaftar yang menunggu persetujuan ditampilkan lebih dahulu.</p></div></div>
        <div class="toolbar-right"><label class="search-field"><input type="search" placeholder="Cari nama, email, telepon, alamat..." aria-label="Cari nasabah" data-table-search="membersTable"></label></div>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="membersTable">
            <thead><tr><th>Nasabah</th><th>Kontak</th><th>Alamat / Lokasi</th><th>Saldo poin</th><th>Status akun</th><th style="text-align:right">Aksi</th></tr></thead>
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
                                    <a class="member-map-link" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($member->address) }}" target="_blank" rel="noopener noreferrer" aria-label="Buka lokasi {{ $member->name }} di Google Maps">📍 Lihat peta</a>
                                </div>
                            @else
                                <span class="member-address-empty">Alamat belum diisi</span>
                            @endif
                        </td>
                        <td><strong class="member-points">{{ number_format((int) $member->points_balance, 0, ',', '.') }}</strong><span class="muted-cell"> poin</span></td>
                        <td>
                            @if($member->registration_status === 'pending')
                                <span class="badge badge-warning">Menunggu persetujuan</span>
                            @elseif($member->registration_status === 'rejected')
                                <span class="badge badge-danger">Pendaftaran ditolak</span>
                            @elseif($member->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions member-row-actions" style="justify-content:flex-end">
                                @if($member->registration_status === 'pending')
                                    <form method="POST" action="{{ route('members.review-registration', $member) }}" data-confirm="Setujui pendaftaran {{ $member->name }}? Akun akan langsung aktif dan dapat digunakan untuk login.">
                                        @csrf @method('PATCH')<input type="hidden" name="status" value="approved">
                                        <button class="btn btn-soft btn-sm" type="submit">✓ Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('members.review-registration', $member) }}" data-confirm="Tolak pendaftaran {{ $member->name }}? Akun tidak dapat digunakan untuk login.">
                                        @csrf @method('PATCH')<input type="hidden" name="status" value="rejected">
                                        <button class="btn btn-danger btn-sm" type="submit">Tolak</button>
                                    </form>
                                @elseif($member->registration_status === 'approved')
                                    <form method="POST" action="{{ route('members.toggle-status', $member) }}" data-confirm="Yakin ingin {{ $member->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun ini?">
                                        @csrf @method('PATCH')
                                        <button class="btn {{ $member->is_active ? 'btn-danger' : 'btn-soft' }} btn-sm" type="submit">{{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                @else
                                    <span class="muted-cell">Sudah diproses</span>
                                @endif
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('members.destroy', $member) }}" data-confirm="Hapus akun nasabah ini? Akun dengan riwayat transaksi tidak dapat dihapus.">
                                    @csrf @method('DELETE')<button class="btn btn-secondary btn-sm" type="submit" aria-label="Hapus nasabah">Hapus</button>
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
