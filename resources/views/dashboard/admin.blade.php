@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Ringkasan aktivitas</p>
        <h1 class="page-title">Selamat datang, {{ auth()->user()->name }} 👋</h1>
        <p class="page-description">Pantau operasional bank sampah dan kelola aktivitas hari ini dari satu tempat.</p>
    </div>
    <div class="page-actions"><a href="{{ route('deposits.create') }}" class="btn btn-primary">＋ Catat setoran</a></div>
</div>

<div class="hero-panel">
    <div class="hero-content">
        <span class="hero-kicker">✦ Dashboard petugas</span>
        <h2 class="hero-title">Dampak baik dimulai dari pengelolaan yang rapi.</h2>
        <p class="hero-copy">Kelola nasabah, catat setoran, pantau poin, dan proses penukaran hadiah tanpa berpindah-pindah tempat.</p>
        <div class="hero-actions">
            <a href="{{ route('deposits.create') }}" class="btn btn-primary">＋ Input setoran baru</a>
            <a href="{{ route('redemptions.index') }}" class="btn btn-secondary">Lihat penukaran →</a>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true"><div class="hero-orbit"></div><div class="hero-leaf">🌱</div></div>
</div>

<div class="stat-grid">
    <article class="stat-card stat-green">
        <div class="stat-top"><span class="stat-label">Total nasabah</span><span class="stat-icon" aria-hidden="true"><svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span></div>
        <div class="stat-value">{{ number_format($memberCount, 0, ',', '.') }}</div>
        <div class="stat-foot">Nasabah terdaftar di sistem</div>
    </article>
    <article class="stat-card stat-blue">
        <div class="stat-top"><span class="stat-label">Total setoran</span><span class="stat-icon" aria-hidden="true"><svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M20 7v5h-5"/><path d="M4.8 9a7.5 7.5 0 0 1 12.6-2L20 12M4 17v-5h5"/><path d="M19.2 15a7.5 7.5 0 0 1-12.6 2L4 12"/></svg></span></div>
        <div class="stat-value">{{ number_format($depositCount, 0, ',', '.') }}</div>
        <div class="stat-foot">Transaksi setoran tercatat</div>
    </article>
    <article class="stat-card stat-lime">
        <div class="stat-top"><span class="stat-label">Poin tersalurkan</span><span class="stat-icon" aria-hidden="true"><svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M12 2.8v18.4M17 7.2c0-1.8-2.2-3.2-5-3.2S7 5.4 7 7.2s2.2 3.3 5 3.3 5 1.4 5 3.3-2.2 3.2-5 3.2-5-1.4-5-3.2"/></svg></span></div>
        <div class="stat-value">{{ number_format($pointTotal, 0, ',', '.') }}</div>
        <div class="stat-foot">Akumulasi poin dari setoran</div>
    </article>
    <article class="stat-card stat-amber">
        <div class="stat-top"><span class="stat-label">Menunggu diproses</span><span class="stat-icon" aria-hidden="true"><svg class="dashboard-icon-svg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/></svg></span></div>
        <div class="stat-value">{{ number_format($pendingRedemptions, 0, ',', '.') }}</div>
        <div class="stat-foot">Permintaan penukaran pending</div>
    </article>
</div>

<section class="stack">
    <div>
        <div class="page-heading" style="margin-bottom:13px;align-items:center">
            <div><p class="eyebrow">Akses cepat</p><h2 class="surface-title" style="font-size:18px">Apa yang ingin kamu kelola?</h2></div>
        </div>
        <div class="quick-grid">
            <a href="{{ route('deposits.create') }}" class="quick-action">
                <div class="quick-action-icon quick-icon-green" aria-hidden="true">
                    <svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/><path d="M19 5v4h-4"/><path d="M5 19v-4h4"/></svg>
                </div>
                <div class="quick-action-copy"><strong>Catat setoran</strong><small>Input sampah nasabah</small></div>
                <div class="quick-action-arrow" aria-hidden="true">→</div>
            </a>
            <a href="{{ route('members.index') }}" class="quick-action">
                <div class="quick-action-icon quick-icon-blue" aria-hidden="true">
                    <svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="quick-action-copy"><strong>Data nasabah</strong><small>{{ ($pendingMemberCount ?? 0) > 0 ? number_format($pendingMemberCount, 0, ",", ".") . ' pendaftaran menunggu persetujuan' : 'Kelola akun anggota' }}</small></div>
                <div class="quick-action-arrow" aria-hidden="true">→</div>
            </a>
            <a href="{{ route('members.create') }}" class="quick-action">
                <div class="quick-action-icon quick-icon-green" aria-hidden="true">
                    <svg class="dashboard-icon-svg" viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2.5 21v-2a6.5 6.5 0 0 1 13 0v2M19 8v8M15 12h8"/></svg>
                </div>
                <div class="quick-action-copy"><strong>Daftarkan nasabah di kantor</strong><small>Input data calon nasabah yang datang langsung</small></div>
                <div class="quick-action-arrow" aria-hidden="true">→</div>
            </a>
            <a href="{{ route('waste-categories.index') }}" class="quick-action">
                <div class="quick-action-icon quick-icon-amber" aria-hidden="true">
                    <svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                </div>
                <div class="quick-action-copy"><strong>Kategori sampah</strong><small>Atur kelompok sampah</small></div>
                <div class="quick-action-arrow" aria-hidden="true">→</div>
            </a>
            <a href="{{ route('rewards.index') }}" class="quick-action">
                <div class="quick-action-icon quick-icon-rose" aria-hidden="true">
                    <svg class="dashboard-icon-svg" viewBox="0 0 24 24"><path d="M20 12v9H4v-9M2 7h20v5H2zM12 21V7"/><path d="M12 7H7.5a2.5 2.5 0 1 1 2.3-3.5C10.8 5.1 12 7 12 7ZM12 7h4.5a2.5 2.5 0 1 0-2.3-3.5C13.2 5.1 12 7 12 7Z"/></svg>
                </div>
                <div class="quick-action-copy"><strong>Katalog hadiah</strong><small>Atur poin dan stok hadiah</small></div>
                <div class="quick-action-arrow" aria-hidden="true">→</div>
            </a>
        </div>
    </div>

    <section class="surface">
        <div class="surface-header"><div><h2 class="surface-title">Setoran terbaru</h2><p class="surface-subtitle">Aktivitas setoran yang baru tercatat di sistem.</p></div><a href="{{ route('deposits.index') }}" class="btn btn-secondary btn-sm">Lihat semua →</a></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Tanggal</th><th>Nasabah</th><th>Jenis sampah</th><th>Berat</th><th>Poin didapat</th></tr></thead><tbody>
            @forelse($latestDeposits as $deposit)
                <tr><td>{{ $deposit->deposited_at->format('d M Y') }}</td><td class="primary-cell">{{ $deposit->user->name }}</td><td>{{ $deposit->wasteType->name }}</td><td>{{ number_format((float)$deposit->weight_kg, 2, ',', '.') }} kg</td><td><span class="badge badge-success">+{{ number_format((float)$deposit->total_points, 0, ',', '.') }} poin</span></td></tr>
            @empty
                <tr><td colspan="5"><div class="empty-state"><div class="empty-icon">♻</div><h3>Belum ada setoran</h3><p>Setoran pertama yang dicatat akan muncul di sini.</p><a href="{{ route('deposits.create') }}" class="btn btn-primary btn-sm">Catat setoran</a></div></td></tr>
            @endforelse
        </tbody></table></div>
    </section>
</section>
@endsection
