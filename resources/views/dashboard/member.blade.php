@extends('layouts.app')
@section('title', 'Dashboard Nasabah')
@section('content')
@php
    $walletLogoPaths = [];
    foreach (['gopay', 'dana', 'ovo', 'shopeepay'] as $walletProvider) {
        $walletPng = "images/ewallet/{$walletProvider}.png";
        $walletSvg = "images/ewallet/{$walletProvider}.svg";
        $walletLogoPaths[$walletProvider] = file_exists(public_path($walletPng))
            ? asset($walletPng)
            : asset($walletSvg);
    }
@endphp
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


<section class="surface member-location" aria-labelledby="member-location-title">
    <div class="member-location-top">
        <div class="member-location-copy">
            <p class="eyebrow">Lokasi drop-point</p>
            <h2 class="surface-title member-location-title" id="member-location-title">Mau setor sampah? Ini lokasi bank kami.</h2>
            <p class="page-description">Kamu bisa melihat alamat dan membuka petunjuk arah langsung dari dashboard, jadi tidak perlu mencari lokasi lagi.</p>

            <div class="member-location-address">
                <span class="member-location-address-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <div>
                    <strong>{{ $bankLocation['name'] }}</strong>
                    <span>{{ $bankLocation['address'] }}</span>
                </div>
            </div>

            <div class="member-location-meta">
                <span><i aria-hidden="true"></i>{{ $bankLocation['hours'] }}</span>
                <span>Koordinat: {{ $bankLocation['latitude'] }}, {{ $bankLocation['longitude'] }}</span>
            </div>

            <div class="member-location-actions">
                <a href="{{ $bankLocation['directions_url'] }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.2"/></svg>
                    Petunjuk arah
                </a>
                <a href="{{ $bankLocation['maps_url'] }}" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">Lihat di Google Maps ↗</a>
            </div>
        </div>

        <div class="member-location-map">
            <div class="member-map-label"><span></span> TITIK BANK SAMPAH</div>
            <iframe
                src="{{ $bankLocation['map_embed_url'] }}"
                title="Peta lokasi {{ $bankLocation['name'] }}"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </div>

    <div class="member-visit-guide" aria-label="Panduan sebelum setor sampah">
        <div class="member-visit-step">
            <span class="member-step-number">01</span>
            <div><strong>Pilah sampahmu</strong><small>Pisahkan sampah berdasarkan jenisnya sebelum dibawa.</small></div>
        </div>
        <div class="member-visit-step">
            <span class="member-step-number">02</span>
            <div><strong>Datang ke lokasi</strong><small>Tekan tombol petunjuk arah untuk membuka rute perjalanan.</small></div>
        </div>
        <div class="member-visit-step">
            <span class="member-step-number">03</span>
            <div><strong>Timbang dan kumpulkan poin</strong><small>Petugas mencatat setoran, lalu poin masuk ke saldo akunmu.</small></div>
        </div>
    </div>
</section>

<section class="surface" id="katalog-hadiah" style="margin-bottom:20px">
    <div class="surface-header">
        <div><p class="eyebrow">Apresiasi untukmu</p><h2 class="surface-title">Katalog hadiah</h2><p class="surface-subtitle">Pilih hadiah yang ingin kamu tukarkan dengan poin.</p></div>
        <span class="badge badge-success">{{ $rewards->count() + 1 }} hadiah tersedia</span>
    </div>
    <div class="surface-body">
        <div class="ewallet-reward-grid">
            <article class="reward-card ewallet-reward-card ewallet-feature-card">
                <div class="ewallet-feature-intro">
                    <div class="ewallet-card-top">
                        <span class="ewallet-card-icon">↗</span>
                        <span class="badge badge-success">Selalu tersedia</span>
                    </div>
                    <h3>Saldo E-Wallet</h3>
                    <p>Ubah poin yang kamu kumpulkan menjadi saldo GoPay, DANA, OVO, atau ShopeePay. Nomor tujuan bisa disesuaikan sebelum pengajuan.</p>
                </div>

                <div class="ewallet-feature-options">
                    <div class="ewallet-brand-strip" aria-label="Pilihan e-wallet">
                        <img src="{{ $walletLogoPaths['gopay'] }}" alt="Logo GoPay">
                        <img src="{{ $walletLogoPaths['dana'] }}" alt="Logo DANA">
                        <img src="{{ $walletLogoPaths['ovo'] }}" alt="Logo OVO">
                        <img src="{{ $walletLogoPaths['shopeepay'] }}" alt="Logo ShopeePay">
                    </div>
                    <div class="reward-points">Mulai Rp5.000 <small>500 poin</small></div>
                    <div class="ewallet-card-foot"><span>1 poin = Rp10</span><span>Tanpa batas stok</span></div>
                </div>

                <div class="ewallet-feature-action">
                    <button type="button" class="btn btn-primary btn-sm ewallet-open-button" data-open-modal="ewalletModal">Tukar saldo e-wallet →</button>
                </div>
            </article>
        </div>

        <div class="reward-section-heading">
            <div>
                <p class="eyebrow">Pilihan lainnya</p>
                <h3>Hadiah fisik</h3>
                <p>Pilih hadiah yang tersedia dan tukarkan dengan poin yang kamu kumpulkan.</p>
            </div>
            <span class="badge badge-info">{{ $rewards->count() }} hadiah</span>
        </div>

        <div class="reward-grid physical-reward-grid">
            @forelse($rewards as $reward)
                @php
                    $maxQty = min(
                        20,
                        (int) $reward->stock,
                        intdiv((int) $user->points_balance, max(1, (int) $reward->points_required))
                    );
                @endphp
                <article class="reward-card">
                    <div class="reward-card-icon">🎁</div>
                    <h3>{{ $reward->name }}</h3>
                    <p>{{ $reward->description ?: 'Hadiah apresiasi untuk nasabah Bank Sampah Digital.' }}</p>
                    <div class="reward-points">{{ number_format($reward->points_required, 0, ',', '.') }} <small>poin / item</small></div>
                    <div class="field-hint" style="margin-top:6px">Stok tersedia: {{ number_format($reward->stock, 0, ',', '.') }}</div>
                    @if($maxQty < 1)<div class="field-hint" style="margin-top:8px;color:#a36b18">Saldo poin belum mencukupi untuk hadiah ini.</div>@endif
                    <form method="POST" action="{{ route('redemptions.store') }}" class="reward-form" data-reward-form data-confirm="Ajukan penukaran hadiah ini?" data-points-required="{{ $reward->points_required }}">
                        @csrf
                        <input type="hidden" name="reward_id" value="{{ $reward->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $maxQty) }}" aria-label="Jumlah {{ $reward->name }}" data-reward-quantity {{ $maxQty < 1 ? 'disabled' : '' }}>
                        <button class="btn btn-primary btn-sm" type="submit" {{ $maxQty < 1 ? 'disabled' : '' }}>{{ $maxQty < 1 ? 'Poin belum cukup' : 'Tukar hadiah' }}</button>
                        <span class="field-hint" data-reward-total>{{ number_format($reward->points_required,0,',','.') }} poin</span>
                    </form>
                </article>
            @empty
                <div class="empty-state" style="grid-column:1/-1"><div class="empty-icon">🎁</div><h3>Belum ada hadiah reguler</h3><p>Hadiah yang sudah diaktifkan petugas akan tampil di area ini. Kamu tetap bisa menukarkan poin menjadi saldo e-wallet.</p></div>
            @endforelse
        </div>
    </div>
</section>

<dialog class="wallet-modal" id="ewalletModal" aria-labelledby="ewalletModalTitle" @if($errors->has('ewallet_provider') || $errors->has('ewallet_number') || $errors->has('ewallet_amount') || (string) old('reward_id') === (string) $ewalletReward->id) data-open-on-load @endif>
    <div class="wallet-modal-panel">
        <div class="wallet-modal-heading">
            <div><p class="eyebrow">Penukaran saldo digital</p><h2 id="ewalletModalTitle">Formulir e-wallet</h2><p>Pilih dompet digital dan pastikan nomor tujuan sudah benar.</p></div>
            <button type="button" class="wallet-modal-close" data-close-modal aria-label="Tutup formulir">×</button>
        </div>

        <form method="POST" action="{{ route('redemptions.store') }}" class="wallet-form" data-wallet-form data-wallet-balance="{{ (int) $user->points_balance }}">
            @csrf
            <input type="hidden" name="reward_id" value="{{ $ewalletReward->id }}">

            <div class="wallet-form-field">
                <label for="ewalletProvider">Pilih e-wallet</label>
                <div class="wallet-provider-control">
                    <div class="wallet-provider-select-wrap">
                        <select class="control wallet-provider-select" id="ewalletProvider" name="ewallet_provider" required data-wallet-provider>
                            <option value="gopay" data-logo="{{ $walletLogoPaths['gopay'] }}" @selected(old('ewallet_provider', 'gopay') === 'gopay')>GoPay</option>
                            <option value="dana" data-logo="{{ $walletLogoPaths['dana'] }}" @selected(old('ewallet_provider') === 'dana')>DANA</option>
                            <option value="ovo" data-logo="{{ $walletLogoPaths['ovo'] }}" @selected(old('ewallet_provider') === 'ovo')>OVO</option>
                            <option value="shopeepay" data-logo="{{ $walletLogoPaths['shopeepay'] }}" @selected(old('ewallet_provider') === 'shopeepay')>ShopeePay</option>
                        </select>
                        <svg class="wallet-provider-chevron" viewBox="0 0 20 20" aria-hidden="true"><path d="m5.5 7.5 4.5 4.5 4.5-4.5"></path></svg>
                    </div>
                    <div class="wallet-provider-preview"><img src="{{ $walletLogoPaths['gopay'] }}" alt="Logo GoPay" data-wallet-logo><span data-wallet-name>GoPay</span></div>
                </div>
                @error('ewallet_provider')<small class="field-hint field-error">{{ $message }}</small>@enderror
            </div>

            <div class="wallet-form-field">
                <label for="ewalletNumber">Nomor HP / nomor e-wallet</label>
                <input class="control" id="ewalletNumber" type="tel" name="ewallet_number" value="{{ old('ewallet_number', $user->phone) }}" placeholder="081234567890" maxlength="25" autocomplete="tel" required>
                <small class="field-hint">Nomor otomatis diambil dari profilmu. Kamu bisa mengubahnya jika nomor e-wallet berbeda.</small>
                @error('ewallet_number')<small class="field-hint field-error">{{ $message }}</small>@enderror
            </div>

            <div class="wallet-form-field">
                <label for="ewalletAmount">Pilih nominal saldo</label>
                <select class="control" id="ewalletAmount" name="ewallet_amount" required data-wallet-amount>
                    <option value="5000" data-points="500" @selected((string) old('ewallet_amount', '5000') === '5000')>Rp5.000 · 500 poin</option>
                    <option value="10000" data-points="1000" @selected((string) old('ewallet_amount') === '10000')>Rp10.000 · 1.000 poin</option>
                    <option value="20000" data-points="2000" @selected((string) old('ewallet_amount') === '20000')>Rp20.000 · 2.000 poin</option>
                    <option value="25000" data-points="2500" @selected((string) old('ewallet_amount') === '25000')>Rp25.000 · 2.500 poin</option>
                    <option value="50000" data-points="5000" @selected((string) old('ewallet_amount') === '50000')>Rp50.000 · 5.000 poin</option>
                </select>
                @error('ewallet_amount')<small class="field-hint field-error">{{ $message }}</small>@enderror
            </div>

            <div class="wallet-conversion-summary">
                <div><span>Saldo poin kamu</span><strong>{{ number_format((int) $user->points_balance, 0, ',', '.') }} poin</strong></div>
                <div><span>Poin yang digunakan</span><strong data-wallet-points>500 poin</strong></div>
                <div class="wallet-conversion-total"><span>Saldo diterima</span><strong data-wallet-cash>Rp5.000</strong></div>
            </div>
            <div class="wallet-insufficient" data-wallet-insufficient hidden>Saldo poinmu belum cukup untuk nominal yang dipilih. Silakan pilih nominal yang lebih kecil.</div>
            <div class="wallet-modal-actions">
                <button type="button" class="btn btn-secondary" data-close-modal>Batalkan</button>
                <button type="submit" class="btn btn-primary" data-wallet-submit>Ajukan penukaran →</button>
            </div>
            <p class="wallet-processing-note">Permintaan akan masuk ke admin untuk diproses. Saldo e-wallet tidak dikirim otomatis oleh aplikasi. Poin akan dikembalikan jika permintaan ditolak.</p>
        </form>
    </div>
</dialog>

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
                    <div class="cell-stack"><strong style="font-size:11px;color:#23412e">{{ $redemption->reward->name }} × {{ $redemption->quantity }}</strong><span class="muted-cell">{{ $redemption->created_at->format('d M Y') }} · {{ number_format($redemption->total_points,0,',','.') }} poin</span>@if($redemption->ewallet_amount)<span class="muted-cell">{{ strtoupper($redemption->ewallet_provider) }} · Rp{{ number_format($redemption->ewallet_amount,0,',','.') }} · {{ $redemption->ewallet_number }}</span>@endif</div>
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
