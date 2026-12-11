@extends('layouts.app')

@section('title', 'Data Setoran')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Operasional bank sampah</p>
        <h1 class="page-title">Data setoran</h1>
        <p class="page-description">Pantau seluruh setoran sampah yang sudah dicatat dan poin yang diperoleh nasabah.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('deposits.create') }}" class="btn btn-primary">＋ Catat setoran</a>
    </div>
</div>

@if(isset($summary))
    <div class="stat-grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
        <article class="stat-card stat-green">
            <div class="stat-top"><span class="stat-label">Transaksi ditemukan</span><span class="stat-icon">♻</span></div>
            <div class="stat-value">{{ number_format($summary['transactions'], 0, ',', '.') }}</div>
            <div class="stat-foot">Sesuai pencarian dan filter</div>
        </article>
        <article class="stat-card stat-blue">
            <div class="stat-top"><span class="stat-label">Total berat</span><span class="stat-icon">⚖</span></div>
            <div class="stat-value">{{ number_format($summary['weight'], 2, ',', '.') }}</div>
            <div class="stat-foot">Kilogram sampah diterima</div>
        </article>
        <article class="stat-card stat-lime">
            <div class="stat-top"><span class="stat-label">Total poin</span><span class="stat-icon">✧</span></div>
            <div class="stat-value">{{ number_format($summary['points'], 0, ',', '.') }}</div>
            <div class="stat-foot">Poin yang dihasilkan</div>
        </article>
    </div>
@else
    <div class="stat-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));max-width:620px">
        <article class="stat-card stat-green">
            <div class="stat-top"><span class="stat-label">Total transaksi setoran</span><span class="stat-icon">♻</span></div>
            <div class="stat-value">{{ number_format($deposits->total(), 0, ',', '.') }}</div>
            <div class="stat-foot">Seluruh setoran yang tercatat</div>
        </article>
        <article class="stat-card stat-lime">
            <div class="stat-top"><span class="stat-label">Ditampilkan</span><span class="stat-icon">▤</span></div>
            <div class="stat-value">{{ $deposits->count() }}</div>
            <div class="stat-foot">Transaksi pada halaman ini</div>
        </article>
    </div>
@endif

<section class="surface deposit-history-surface">
    <div class="deposit-history-header">
        <div>
            <h2 class="surface-title">Riwayat setoran</h2>
            <p class="surface-subtitle">Cari transaksi berdasarkan nasabah, jenis sampah, atau tanggal.</p>
        </div>
        @if(isset($summary))
            <span class="badge badge-info">{{ number_format($summary['transactions'], 0, ',', '.') }} transaksi</span>
        @endif
    </div>

    @if(isset($filters))
        <form method="GET" action="{{ route('deposits.index') }}" class="deposit-filter-form">
            <label class="deposit-filter-field deposit-filter-keyword">
                <span class="field-label">Kata kunci</span>
                <span class="deposit-search-control">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
                    <input class="control" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama nasabah atau jenis sampah" aria-label="Cari nama nasabah atau jenis sampah">
                </span>
            </label>

            <label class="deposit-filter-field">
                <span class="field-label">Dari tanggal</span>
                <input class="control" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
            </label>

            <label class="deposit-filter-field">
                <span class="field-label">Sampai tanggal</span>
                <input class="control" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
            </label>

            <div class="deposit-filter-actions">
                <button class="btn btn-primary" type="submit">Terapkan</button>
                <a href="{{ route('deposits.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    @else
        <div class="deposit-filter-form deposit-filter-form-simple">
            <label class="deposit-filter-field deposit-filter-keyword">
                <span class="field-label">Cari transaksi</span>
                <span class="deposit-search-control">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
                    <input class="control" type="search" data-table-search="depositsTable" placeholder="Cari nasabah atau jenis sampah..." aria-label="Cari setoran">
                </span>
            </label>
        </div>
    @endif

    <div class="table-wrap">
        <table class="data-table" id="depositsTable">
            <thead>
                <tr>
                    <th>Tanggal setoran</th>
                    <th>Nasabah</th>
                    <th>Jenis sampah</th>
                    <th>Berat</th>
                    <th>Poin diperoleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deposits as $deposit)
                    <tr data-search-row>
                        <td>
                            <span class="primary-cell">{{ $deposit->deposited_at->format('d M Y') }}</span>
                            <div class="muted-cell">{{ $deposit->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="primary-cell">{{ $deposit->user->name }}</td>
                        <td>{{ $deposit->wasteType->name }}</td>
                        <td>{{ number_format((float) $deposit->weight_kg, 2, ',', '.') }} kg</td>
                        <td><span class="badge badge-success">+{{ number_format((float) $deposit->total_points, 0, ',', '.') }} poin</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">♻</div>
                                <h3>Belum ada transaksi setoran</h3>
                                <p>Catat setoran pertama untuk mulai membangun riwayat aktivitas.</p>
                                <a href="{{ route('deposits.create') }}" class="btn btn-primary btn-sm">Catat setoran</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                <tr data-search-empty hidden>
                    <td colspan="5">
                        <div class="empty-state">
                            <h3>Setoran tidak ditemukan</h3>
                            <p>Coba kata kunci lain.</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    @if($deposits->hasPages())
        <div class="pagination-wrap">{{ $deposits->links() }}</div>
    @endif
</section>
@endsection
