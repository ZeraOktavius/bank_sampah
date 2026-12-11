@extends('layouts.app')
@section('title', 'Penukaran Poin')
@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
@endphp
<div class="page-heading">
    <div><p class="eyebrow">{{ $isAdmin ? 'Manajemen transaksi' : 'Aktivitas akun' }}</p><h1 class="page-title">{{ $isAdmin ? 'Transaksi penukaran' : 'Riwayat penukaran' }}</h1><p class="page-description">{{ $isAdmin ? 'Tinjau permintaan nasabah, setujui, tolak, atau selesaikan penyerahan hadiah.' : 'Pantau status permintaan penukaran hadiah yang sudah kamu ajukan.' }}</p></div>
    @unless($isAdmin)<div class="page-actions"><a href="{{ route('dashboard') }}#katalog-hadiah" class="btn btn-primary">Jelajahi hadiah →</a></div>@endunless
</div>

<div class="stat-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));max-width:620px">
    <article class="stat-card stat-green"><div class="stat-top"><span class="stat-label">Total transaksi ditampilkan</span><span class="stat-icon">⇄</span></div><div class="stat-value">{{ number_format($redemptions->total(),0,',','.') }}</div><div class="stat-foot">{{ $isAdmin ? 'Seluruh permintaan nasabah' : 'Riwayat penukaran akunmu' }}</div></article>
    <article class="stat-card stat-amber"><div class="stat-top"><span class="stat-label">Perlu perhatian</span><span class="stat-icon">◷</span></div><div class="stat-value">{{ $redemptions->where('status','pending')->count() }}</div><div class="stat-foot">Status menunggu pada halaman ini</div></article>
</div>

<section class="surface">
    <div class="toolbar"><div><h2 class="surface-title">Daftar transaksi</h2><p class="surface-subtitle">Status transaksi diperbarui sesuai proses penyerahan hadiah atau transfer saldo.</p></div><div class="toolbar-right"><label class="search-field"><input type="search" data-table-search="redemptionsTable" placeholder="Cari hadiah, nasabah, atau nomor e-wallet..." aria-label="Cari transaksi"></label></div></div>
    <div class="table-wrap">
        <table class="data-table" id="redemptionsTable">
            <thead><tr><th>Tanggal</th>@if($isAdmin)<th>Nasabah</th>@endif<th>Hadiah / Tujuan</th><th>Jumlah</th><th>Total poin</th><th>Status</th>@if($isAdmin)<th style="text-align:right">Tindakan</th>@endif</tr></thead>
            <tbody>
            @forelse($redemptions as $redemption)
                @php
                    $statusClass = ['pending'=>'badge-warning','approved'=>'badge-info','completed'=>'badge-success','rejected'=>'badge-danger'][$redemption->status] ?? 'badge-neutral';
                    $providerName = ['gopay'=>'GoPay','dana'=>'DANA','ovo'=>'OVO','shopeepay'=>'ShopeePay'][$redemption->ewallet_provider] ?? null;
                @endphp
                <tr data-search-row>
                    <td><span class="primary-cell">{{ $redemption->created_at->format('d M Y') }}</span><div class="muted-cell">{{ $redemption->created_at->format('H:i') }} WIB</div></td>
                    @if($isAdmin)<td class="primary-cell">{{ $redemption->user->name }}</td>@endif
                    <td>
                        <div class="cell-stack">
                            <strong class="primary-cell">{{ $redemption->reward->name }}</strong>
                            @if($redemption->ewallet_amount)
                                <span class="wallet-transaction-amount">{{ $providerName }} · Rp{{ number_format($redemption->ewallet_amount,0,',','.') }}</span>
                                <span class="muted-cell">Tujuan: {{ $redemption->ewallet_number }}</span>
                            @else
                                <span class="muted-cell">{{ $redemption->reward->description ?: 'Hadiah katalog Bank Sampah Digital' }}</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $redemption->ewallet_amount ? '1 pengajuan' : $redemption->quantity . ' item' }}</td>
                    <td><strong style="color:#16713a">{{ number_format($redemption->total_points,0,',','.') }}</strong><span class="muted-cell"> poin</span></td>
                    <td><span class="badge {{ $statusClass }}">{{ ucfirst($redemption->status) }}</span></td>
                    @if($isAdmin)
                        <td><div class="table-actions" style="justify-content:flex-end">
                            @if($redemption->status === 'pending')
                                <form method="POST" action="{{ route('redemptions.status',$redemption) }}" data-confirm="{{ $redemption->ewallet_amount ? 'Setujui permintaan ini dan proses transfer ke nomor tujuan yang tercantum?' : 'Setujui permintaan penukaran ini?' }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button type="submit" class="btn btn-soft btn-sm">✓ Setujui</button></form>
                                <form method="POST" action="{{ route('redemptions.status',$redemption) }}" data-confirm="Tolak permintaan ini? Poin nasabah akan dikembalikan.">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button type="submit" class="btn btn-danger btn-sm">Tolak</button></form>
                            @elseif($redemption->status === 'approved')
                                <form method="POST" action="{{ route('redemptions.status',$redemption) }}" data-confirm="{{ $redemption->ewallet_amount ? 'Apakah saldo sudah benar-benar dikirim ke nomor tujuan yang tercantum?' : 'Apakah hadiah sudah diserahkan kepada nasabah?' }}">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button type="submit" class="btn btn-primary btn-sm">Selesaikan →</button></form>
                            @else
                                <span class="muted-cell">Tidak ada tindakan</span>
                            @endif
                        </div></td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $isAdmin ? 7 : 5 }}"><div class="empty-state"><div class="empty-icon">⇄</div><h3>Belum ada penukaran</h3><p>{{ $isAdmin ? 'Permintaan penukaran dari nasabah akan muncul di sini.' : 'Pengajuan penukaran hadiahmu akan tampil di sini.' }}</p></div></td></tr>
            @endforelse
            <tr data-search-empty hidden><td colspan="{{ $isAdmin ? 7 : 5 }}"><div class="empty-state"><h3>Transaksi tidak ditemukan</h3><p>Coba kata kunci lain.</p></div></td></tr>
            </tbody>
        </table>
    </div>
    @if($redemptions->hasPages())<div class="pagination-wrap">{{ $redemptions->links() }}</div>@endif
</section>

@if($isAdmin)
    <div class="notice" style="margin-top:16px"><span class="notice-icon">ℹ</span><span>Alur transaksi: <strong>Pending → Approved → Completed</strong>. Untuk e-wallet, admin perlu mengirim saldo secara manual ke penyedia dan nomor yang tercantum, lalu pilih Selesaikan setelah transfer berhasil. Jika ditolak, poin nasabah dikembalikan otomatis.</span></div>
@endif
@endsection
