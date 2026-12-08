@extends('layouts.app')
@section('title', 'Dashboard Nasabah')
@section('content')
<div class="page-heading">
    <div><p class="eyebrow">Area nasabah</p><h1 class="page-title">Halo, {{ $user->name }}! 🌿</h1><p class="page-description">Setiap setoran kecil punya arti. Yuk, pantau perjalanan baikmu.</p></div>
    <div class="page-actions"><a href="#katalog-hadiah" class="btn btn-primary">Jelajahi hadiah ↓</a></div>
</div>

<div class="content-grid" style="margin-bottom:20px">
    <section class="balance-card">
        <div class="balance-label">Saldo poin kamu saat ini</div>
        <div class="balance-value">{{ number_format((int)$user->points_balance, 0, ',', '.') }} <small>poin</small></div>
        <div class="balance-caption">Kumpulkan poin dari setiap setoran sampah yang diterima.</div>
        <div class="balance-bottom"><span>♻ Terus pilah, terus berdampak</span><a href="#riwayat-setoran" style="color:#fff;font-weight:800">Lihat aktivitas →</a></div>
    </section>
    <section class="surface" style="padding:21px">
        <p class="eyebrow">Mulai dari sini</p><h2 class="surface-title" style="font-size:17px">Poinmu bisa jadi manfaat.</h2><p class="page-description" style="margin-bottom:16px">Tukarkan poin yang sudah kamu kumpulkan dengan hadiah yang tersedia.</p>
        <a href="#katalog-hadiah" class="btn btn-primary">Lihat katalog hadiah <span>→</span></a>
        <div style="margin-top:17px;padding-top:14px;border-top:1px solid var(--bsd-line);color:#839087;font-size:10px">💚 Saldo poin akan diperbarui setelah setoran dicatat petugas.</div>
    </section>
</div>

<section class="surface" id="katalog-hadiah" style="margin-bottom:20px">
    <div class="surface-header"><div><p class="eyebrow">Apresiasi untukmu</p><h2 class="surface-title">Katalog hadiah</h2><p class="surface-subtitle">Pilih hadiah yang ingin kamu tukarkan dengan poin.</p></div><span class="badge badge-success">{{ $rewards->count() }} hadiah tersedia</span></div>
    <div class="surface-body">
        <div class="reward-grid">
            @forelse($rewards as $reward)
                @php($maxQty = min(20, (int)$reward->stock, intdiv((int)$user->points_balance, max(1, (int)$reward->points_required)))))
                <article class="reward-card">
                    <div class="reward-card-icon">🎁</div>
                    <h3>{{ $reward->name }}</h3>
                    <p>{{ $reward->description ?: 'Hadiah apresiasi untuk nasabah Bank Sampah Digital.' }}</p>
                    <div class="reward-points">{{ number_format($reward->points_required, 0, ',', '.') }} <small>poin / item</small></div>
                    <div class="field-hint" style="margin-top:6px">Stok tersedia: {{ $reward->stock }}</div>
                    <form method="POST" action="{{ route('redemptions.store') }}" class="reward-form" data-reward-form data-confirm="Ajukan penukaran hadiah ini?" data-points-required="{{ $reward->points_required }}">
                        @csrf<input type="hidden" name="reward_id" value="{{ $reward->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $maxQty) }}" aria-label="Jumlah {{ $reward->name }}" data-reward-quantity {{ $maxQty < 1 ? 'disabled' : '' }}>
                        <button class="btn btn-primary btn-sm" type="submit" {{ $maxQty < 1 ? 'disabled' : '' }}>{{ $maxQty < 1 ? 'Poin belum cukup' : 'Tukar hadiah' }}</button>
                        <span class="field-hint" data-reward-total>{{ number_format($reward->points_required,0,',','.') }} poin</span>
                    </form>
                    @if($maxQty < 1)<div class="field-hint" style="margin-top:8px;color:#a36b18">Saldo poin belum mencukupi untuk hadiah ini.</div>@endif
                </article>
            @empty
                <div class="empty-state" style="grid-column:1/-1"><div class="empty-icon">🎁</div><h3>Belum ada hadiah tersedia</h3><p>Hadiah yang sudah diaktifkan petugas akan tampil di area ini.</p></div>
            @endforelse
        </div>
    </div>
</section>

<div class="content-grid">
    <section class="surface" id="riwayat-setoran">
        <div class="surface-header"><div><h2 class="surface-title">Riwayat setoran</h2><p class="surface-subtitle">Sampah yang sudah kamu setorkan.</p></div><span class="badge badge-info">{{ $deposits->count() }} terbaru</span></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Tanggal</th><th>Jenis sampah</th><th>Berat</th><th>Poin</th></tr></thead><tbody>
            @forelse($deposits as $deposit)<tr><td>{{ $deposit->deposited_at->format('d M Y') }}</td><td class="primary-cell">{{ $deposit->wasteType->name }}</td><td>{{ number_format((float)$deposit->weight_kg,2,',','.') }} kg</td><td><span class="badge badge-success">+{{ number_format((float)$deposit->total_points,0,',','.') }}</span></td></tr>
            @empty<tr><td colspan="4"><div class="empty-state"><div class="empty-icon">♻</div><h3>Belum ada riwayat</h3><p>Riwayat setoranmu akan muncul setelah petugas mencatat transaksi.</p></div></td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="surface">
        <div class="surface-header"><div><h2 class="surface-title">Status penukaran</h2><p class="surface-subtitle">Pantau hadiah yang kamu ajukan.</p></div><a href="{{ route('redemptions.index') }}" class="btn btn-secondary btn-sm">Semua →</a></div>
        <div class="surface-body" style="padding-top:8px">
            @forelse($redemptions as $redemption)
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 0;border-bottom:1px solid #edf2ee">
                    <div class="cell-stack"><strong style="font-size:11px;color:#23412e">{{ $redemption->reward->name }} × {{ $redemption->quantity }}</strong><span class="muted-cell">{{ $redemption->created_at->format('d M Y') }} · {{ number_format($redemption->total_points,0,',','.') }} poin</span></div>
                    @php($statusClass = ['pending'=>'badge-warning','approved'=>'badge-info','completed'=>'badge-success','rejected'=>'badge-danger'][$redemption->status] ?? 'badge-neutral')
                    <span class="badge {{ $statusClass }}">{{ ucfirst($redemption->status) }}</span>
                </div>
            @empty
                <div class="empty-state"><div class="empty-icon">🎁</div><h3>Belum ada penukaran</h3><p>Penukaran hadiah yang kamu ajukan akan muncul di sini.</p></div>
            @endforelse
        </div>
    </section>
</div>
@endsection