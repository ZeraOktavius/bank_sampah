
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#15803D">

    <meta name="description"
          content="Bank Sampah Digital - Ubah sampah menjadi poin dan hadiah untuk lingkungan yang lebih baik.">

    <title>Bank Sampah Digital — Small Action, Big Impact</title>

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/logo_bsd.png') }}">

    <!-- GOOGLE FONTS -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- LEAFLET CSS -->

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- LANDING PAGE CSS -->

    <link rel="stylesheet"
          href="{{ asset('css/landing-base.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/landing-premium.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/landing-location.css') }}">

</head>

<body>

    @php
        $portalUrl = auth()->check()
            ? route('dashboard')
            : route('login');
    @endphp

    <!-- =====================================
         NAVIGATION
    ====================================== -->

    <div class="navbar-wrapper">

        <nav class="navbar" aria-label="Navigasi utama">

            <a href="#beranda" class="brand">

                <img src="{{ asset('images/logo_bsd.png') }}"
                     alt="Logo Bank Sampah Digital"
                     class="brand-logo">

                <div>
                    <div class="brand-name">
                        Bank Sampah Digital
                    </div>

                    <small>Pengelolaan Sampah Terintegrasi</small>
                </div>

            </a>

            <div class="nav-links" id="navLinks">

                <a href="#beranda">Beranda</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#lokasi">Lokasi Drop-Point</a>
                <a href="#katalog">Katalog &amp; Poin</a>
                <a href="#hadiah">Tukar Hadiah</a>

                @guest

                    <a href="{{ route('login') }}"
                       class="mobile-auth">
                        Masuk Akun
                    </a>

                    <a href="#"
                       class="mobile-auth"
                       onclick="event.preventDefault(); openModal('joinModal')">
                        Daftar Nasabah
                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="mobile-auth">
                        Buka Dashboard
                    </a>

                @endguest

            </div>

            <div class="nav-actions">

                @guest

                    <a href="{{ route('login') }}"
                       class="btn btn-outline">
                        Masuk
                    </a>

                    <button type="button"
                            class="btn btn-primary"
                            onclick="openModal('joinModal')">

                        Daftar
                        <i data-lucide="arrow-up-right" width="16"></i>

                    </button>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-primary">

                        Dashboard
                        <i data-lucide="layout-dashboard" width="18"></i>

                    </a>

                @endguest

            </div>

            <button type="button"
                    class="menu-toggle"
                    aria-label="Buka menu"
                    aria-controls="navLinks"
                    aria-expanded="false"
                    onclick="toggleMenu()">

                <i data-lucide="menu"></i>

            </button>

        </nav>

    </div>

    <main>

        <!-- =====================================
             HERO SECTION
        ====================================== -->

        <section class="hero" id="beranda">

            <div class="container hero-grid">

                <div class="hero-content reveal">

                    <div class="hero-badge">
                        <span class="pulse-dot"></span>
                        KECIL AKSINYA. BESAR ARTINYA.
                    </div>

                    <h1>
                        Sampahmu punya

                        <span class="green">
                            nilai &amp; masa depan baru.
                        </span>
                    </h1>

                    <p class="hero-description">
                        Mulai perubahan dari rumah. Pilah sampah,
                        setor ke bank sampah, kumpulkan poin,
                        dan tukarkan kontribusimu dengan hadiah
                        yang bermanfaat. Bersama kita menciptakan
                        bumi yang lebih hijau.
                    </p>

                    <div class="hero-actions">

                        <a href="#lokasi"
                           class="btn btn-primary">

                            <i data-lucide="map-pin" width="18"></i>
                            Temukan Drop-Point

                        </a>

                        <button type="button"
                                class="btn btn-outline"
                                onclick="openModal('demoModal')">

                            <i data-lucide="play-circle" width="18"></i>
                            Coba Live Demo

                        </button>

                    </div>

                    <!-- DYNAMIC STATISTICS -->

                    <div class="hero-stats">

                        <div class="stat">

                            <strong>
                                {{ $totalWasteTypes }} Jenis
                            </strong>

                            <span>Sampah diterima</span>

                        </div>

                        <div class="stat">

                            <strong>1 Titik</strong>
                            <span>Drop-point Jember</span>

                        </div>

                        <div class="stat">

                            <strong>24 Jam</strong>
                            <span>Jam operasional</span>

                        </div>

                    </div>

                </div>

                <!-- =====================================
                     DYNAMIC POINT CALCULATOR
                ====================================== -->

                <div class="calculator reveal">

                    <div class="calculator-top">

                        <div>

                            <span class="eyebrow">
                                Simulasi Instan
                            </span>

                            <h2>Kalkulator Poin Sampah</h2>

                        </div>

                        <div class="calculator-icon">
                            <i data-lucide="calculator"></i>
                        </div>

                    </div>

                    <div class="form-group">

                        <label for="wasteType">
                            Jenis Sampah Terpilah
                        </label>

                        <select id="wasteType"
                                class="form-control"
                                onchange="calculatePoints()"
                                @disabled($wastes->isEmpty())>

                            @forelse ($wastes as $waste)

                                <option value="{{ $waste['points'] }}">

                                    {{ $waste['name'] }}

                                </option>

                            @empty

                                <option value="0">
                                    Belum ada jenis sampah aktif
                                </option>

                            @endforelse

                        </select>

                    </div>

                    <div class="form-group">

                        <label for="weight">
                            Perkiraan Berat Sampah
                        </label>

                        <div class="weight-row">

                            <input type="number"
                                   id="weight"
                                   class="form-control"
                                   min="0"
                                   max="50"
                                   step="0.01"
                                   value="5"
                                   oninput="syncWeight()"
                                   @disabled($wastes->isEmpty())>

                            <strong>Kg</strong>

                        </div>

                        <input type="range"
                               id="weightRange"
                               min="0"
                               max="50"
                               step="0.01"
                               value="5"
                               aria-label="Perkiraan berat sampah"
                               oninput="syncRange()"
                               @disabled($wastes->isEmpty())>

                        <p id="rateText" class="small-text">
                            0 Poin / Kg
                        </p>

                    </div>

                    <div class="point-result">

                        <small>ESTIMASI POIN DIPEROLEH</small>

                        <strong>
                            <span id="pointResult">0</span> Poin
                        </strong>

                        <p id="rewardMessage" aria-live="polite">
                            Setiap kilogram memberikan manfaat.
                        </p>

                    </div>

                    <a href="#lokasi"
                       class="btn btn-primary full-width">

                        Temukan Tempat Setor
                        <i data-lucide="arrow-right" width="18"></i>

                    </a>

                    <p class="small-text">
                        Nilai poin mengikuti data jenis sampah aktif
                        yang dikelola oleh petugas. Poin sebenarnya
                        ditentukan berdasarkan penimbangan dan pencatatan
                        setoran oleh petugas.
                    </p>

                </div>

            </div>

        </section>

        <!-- =====================================
             TRUST STRIP
        ====================================== -->

        <div class="trust-strip">

            <div class="container trust-items">

                <div>
                    <i data-lucide="shield-check"></i>
                    Transaksi Transparan
                </div>

                <div>
                    <i data-lucide="leaf"></i>
                    Ramah Lingkungan
                </div>

                <div>
                    <i data-lucide="coins"></i>
                    Sampah Bernilai
                </div>

                <div>
                    <i data-lucide="users"></i>
                    Gerakan Bersama
                </div>

            </div>

        </div>

        <!-- =====================================
             HOW IT WORKS
        ====================================== -->

        <section class="section" id="cara-kerja">

            <div class="container">

                <div class="reveal">

                    <span class="eyebrow">
                        Alur Mudah &amp; Transparan
                    </span>

                    <h2 class="section-title">
                        Tiga langkah ubah sampah
                        <span class="green">jadi berkah.</span>
                    </h2>

                    <p class="section-description">
                        Tidak perlu proses rumit untuk memberikan
                        dampak positif bagi lingkungan.
                        Semua dimulai dari kebiasaan sederhana.
                    </p>

                </div>

                <div class="steps-grid">

                    <article class="step-card reveal">

                        <span class="step-number">01</span>

                        <div class="step-icon">
                            <i data-lucide="recycle"
                               width="32"
                               height="32"></i>
                        </div>

                        <h3>Pilah dari Rumah</h3>

                        <p>
                            Pisahkan plastik, kardus, kertas,
                            kaca, dan logam sesuai jenisnya.
                            Pastikan sampah dipilah dengan aman.
                        </p>

                    </article>

                    <article class="step-card reveal">

                        <span class="step-number">02</span>

                        <div class="step-icon">
                            <i data-lucide="map-pin"
                               width="32"
                               height="32"></i>
                        </div>

                        <h3>Antar ke Drop-Point</h3>

                        <p>
                            Bawa sampah terpilahmu ke Bank Sampah Digital
                            di Sumbersari, Jember. Lihat lokasi tujuan
                            melalui peta interaktif pada website.
                        </p>

                    </article>

                    <article class="step-card reveal">

                        <span class="step-number">03</span>

                        <div class="step-icon">
                            <i data-lucide="gift"
                               width="32"
                               height="32"></i>
                        </div>

                        <h3>Kumpulkan &amp; Tukar Poin</h3>

                        <p>
                            Petugas mencatat setoranmu.
                            Kumpulkan poin dan tukarkan
                            dengan hadiah yang tersedia.
                        </p>

                    </article>

                </div>

            </div>

        </section>

        <!-- =====================================
             LOCATION EXPLORER
        ====================================== -->

        <section class="section location-section"
                 id="lokasi">

            <div class="container">

                <div class="reveal">

                    <span class="eyebrow">Location Explorer</span>

                    <h2 class="section-title">
                        Dekat rumahmu,
                        <span class="green">siap melayani.</span>
                    </h2>

                    <p class="section-description">
                        Temukan lokasi Bank Sampah Digital
                        di Sumbersari, Jember. Gunakan peta interaktif
                        untuk mengetahui lokasi dan perkiraan jarak
                        dari posisimu.
                    </p>

                </div>

                <div class="location-grid reveal">

                    <div class="map-wrapper">

                        <div class="map-topbar">

                            <div class="map-topbar-title">
                                <i data-lucide="map" width="18"></i>
                                Peta Lokasi Drop-Point
                            </div>

                            <div class="map-active-pill">
                                <span class="map-active-dot"></span>
                                JEMBER · 1 TITIK
                            </div>

                        </div>

                        <div id="map"
                             aria-label="Peta lokasi Bank Sampah Digital Jember">
                        </div>

                        <div class="map-legend">

                            <div class="map-legend-item">
                                <span class="legend-dot legend-bank"></span>
                                Bank Sampah Digital
                            </div>

                            <div class="map-legend-item">
                                <span class="legend-dot legend-user"></span>
                                Lokasi Kamu
                            </div>

                        </div>

                    </div>

                    <div class="location-card">

                        <div class="location-brand">

                            <img src="{{ $bankLocation['logo'] }}"
                                 alt="Logo Bank Sampah Digital">

                            <div>

                                <span class="eyebrow">
                                    Titik Drop-Point
                                </span>

                                <div class="location-brand-name">
                                    {{ $bankLocation['name'] }}
                                </div>

                            </div>

                        </div>

                        <div class="location-detail">

                            <i data-lucide="map-pin" width="20"></i>

                            <div>

                                <strong>Alamat Lengkap</strong>

                                <span>
                                    {{ $bankLocation['address'] }}
                                </span>

                            </div>

                        </div>

                        <div class="location-detail">

                            <i data-lucide="navigation" width="20"></i>

                            <div>

                                <strong>Koordinat Lokasi</strong>

                                <span>
                                    {{ $bankLocation['latitude'] }},
                                    {{ $bankLocation['longitude'] }}
                                </span>

                            </div>

                        </div>

                        <div class="operating-hours">

                            <i data-lucide="clock"
                               width="24"
                               height="24"></i>

                            <div>

                                <strong>Buka 24 Jam</strong>

                                <small>
                                    {{ $bankLocation['hours'] }}
                                </small>

                            </div>

                        </div>

                        <div class="location-detail">

                            <i data-lucide="recycle" width="20"></i>

                            <div>

                                <strong>Layanan Bank Sampah</strong>

                                <span>
                                    Penimbangan sampah, pencatatan setoran,
                                    pengumpulan poin, dan penukaran hadiah.
                                </span>

                            </div>

                        </div>

                        <div class="distance-card">

                            <div class="distance-icon">
                                <i data-lucide="route" width="22"></i>
                            </div>

                            <div>

                                <small>JARAK DARI LOKASIMU</small>

                                <strong class="distance-value"
                                        id="distanceValue">
                                    -- Km
                                </strong>

                                <span class="distance-note">
                                    Jarak garis lurus, bukan jarak perjalanan.
                                </span>

                            </div>

                        </div>

                        <div class="location-actions">

                            <button type="button"
                                    id="locationButton"
                                    class="btn btn-primary"
                                    onclick="findMyLocation()">

                                <i data-lucide="locate-fixed" width="18"></i>
                                Gunakan Lokasi Saya

                            </button>

                            <button type="button"
                                    class="btn btn-outline"
                                    onclick="focusBankLocation()">

                                <i data-lucide="map-pin" width="18"></i>
                                Fokus Lokasi Bank Sampah

                            </button>

                        </div>

                        <p class="map-status"
                           id="mapStatus"
                           aria-live="polite">

                            Aktifkan izin lokasi untuk mengetahui
                            jarakmu dari Bank Sampah Digital.

                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- =====================================
             DYNAMIC WASTE CATALOG
        ====================================== -->

        <section class="section" id="katalog">

            <div class="container">

                <div class="section-header reveal">

                    <div>

                        <span class="eyebrow">
                            Waste Marketplace
                        </span>

                        <h2 class="section-title">
                            Beda jenis,
                            <span class="green">sama berharganya.</span>
                        </h2>

                        <p class="section-description">

                            Tersedia {{ $totalWasteTypes }} jenis sampah aktif.
                            Nilai konversi poin mengikuti data
                            yang dikelola petugas Bank Sampah Digital.

                        </p>

                    </div>

                    <button type="button"
                            class="btn btn-outline"
                            onclick="openModal('guideModal')">

                        <i data-lucide="book-open" width="18"></i>
                        Panduan Memilah

                    </button>

                </div>

                <!-- CATEGORY FILTERS -->

                <div class="filters">

                    <button type="button"
                            class="filter-btn active"
                            aria-pressed="true"
                            onclick="filterWaste('all', this)">

                        Semua ({{ $totalWasteTypes }})

                    </button>

                    <button type="button"
                            class="filter-btn"
                            aria-pressed="false"
                            onclick="filterWaste('plastik', this)">

                        Plastik ({{ $wastes->where('category', 'plastik')->count() }})

                    </button>

                    <button type="button"
                            class="filter-btn"
                            aria-pressed="false"
                            onclick="filterWaste('kertas', this)">

                        Kertas ({{ $wastes->where('category', 'kertas')->count() }})

                    </button>

                    <button type="button"
                            class="filter-btn"
                            aria-pressed="false"
                            onclick="filterWaste('logam', this)">

                        Logam ({{ $wastes->where('category', 'logam')->count() }})

                    </button>

                    <button type="button"
                            class="filter-btn"
                            aria-pressed="false"
                            onclick="filterWaste('kaca', this)">

                        Kaca ({{ $wastes->where('category', 'kaca')->count() }})

                    </button>

                    <button type="button"
                            class="filter-btn"
                            aria-pressed="false"
                            onclick="filterWaste('lainnya', this)">

                        Lainnya ({{ $wastes->where('category', 'lainnya')->count() }})

                    </button>

                </div>

                <!-- WASTE DATA FROM DATABASE -->

                <div class="catalog-grid" id="catalogGrid">

                    @forelse ($wastes as $waste)

                        <article class="waste-card"
                                 data-category="{{ $waste['category'] }}">

                            <div class="waste-visual">

                                <span aria-hidden="true">
                                    {{ $waste['icon'] }}
                                </span>

                            </div>

                            <span class="eyebrow">
                                {{ ucfirst($waste['category']) }}
                            </span>

                            <h3>{{ $waste['name'] }}</h3>

                            <p>{{ $waste['description'] }}</p>

                            <span class="point-pill">

                                {{ number_format(
                                    $waste['points'],
                                    fmod($waste['points'], 1) === 0.0 ? 0 : 2,
                                    ',',
                                    '.'
                                ) }}

                                Poin / Kg

                            </span>

                        </article>

                    @empty

                        <p class="section-description">
                            Belum ada jenis sampah aktif.
                            Silakan hubungi petugas.
                        </p>

                    @endforelse

                </div>

                <p id="emptyCategory"
                   class="small-text"
                   hidden>

                    Belum ada jenis sampah dalam kategori ini.

                </p>

                <p class="small-text">
                    Nilai poin dapat berubah sesuai pengaturan petugas.
                    Hasil akhir mengikuti penimbangan sampah.
                </p>

            </div>

        </section>

        <!-- =====================================
             DYNAMIC REWARDS
        ====================================== -->

        <section class="section rewards-section"
                 id="hadiah">

            <div class="container">

                <div class="section-header reveal">

                    <div>

                        <span class="eyebrow">
                            Apresiasi Langkah Baikmu
                        </span>

                        <h2 class="section-title">
                            Tukar poin dengan<br>
                            hadiah pilihan.
                        </h2>

                        <p class="section-description">

                            Tersedia {{ $totalRewards }} pilihan hadiah
                            yang masih memiliki stok.

                            Karena setiap kontribusi kecilmu
                            layak mendapatkan apresiasi.

                        </p>

                    </div>

                    <a href="{{ $portalUrl }}"
                       class="btn btn-lime">

                        @guest
                            Masuk untuk Tukar Poin
                        @else
                            Buka Dashboard
                        @endguest

                        <i data-lucide="arrow-right" width="18"></i>

                    </a>

                </div>

                <div class="rewards-grid">

                    @forelse ($rewards as $reward)

                        <article class="reward-card reveal">

                            <div class="reward-image"
                                 aria-hidden="true">

                                {{ $reward['icon'] }}

                            </div>

                            <h3>{{ $reward['name'] }}</h3>

                            <p>
                                Tukarkan poin hasil setoran sampahmu
                                dengan hadiah pilihan ini.
                            </p>

                            <span class="point-pill">

                                {{ number_format($reward['points'], 0, ',', '.') }}
                                Poin

                            </span>

                            <p>
                                <i data-lucide="package" width="15"></i>

                                Stok tersedia:
                                <strong>{{ $reward['stock'] }}</strong>
                            </p>

                            @if ($reward['stock'] > 0)

                                <a href="{{ auth()->check() ? route('redemptions.index') : route('login') }}"
                                   class="btn btn-lime full-width">

                                    Tukar Hadiah

                                    <i data-lucide="arrow-right" width="17"></i>

                                </a>

                            @else

                                <button type="button"
                                        class="btn btn-outline full-width"
                                        disabled>

                                    Stok Habis

                                </button>

                            @endif

                        </article>

                    @empty

                        <p class="section-description">
                            Belum ada hadiah aktif yang tersedia.
                        </p>

                    @endforelse

                </div>

            </div>

        </section>

        <!-- =====================================
             CALL TO ACTION
        ====================================== -->

        <section class="section">

            <div class="container">

                <div class="cta reveal">

                    <h2>
                        Masa depan yang lebih hijau<br>
                        dimulai dari kamu.
                    </h2>

                    <p>
                        Bergabung bersama Bank Sampah Digital
                        dan jadikan setiap sampah terpilah
                        sebagai langkah menuju perubahan.
                    </p>

                    <div class="cta-actions">

                        @guest

                            <button type="button"
                                    class="btn btn-lime"
                                    onclick="openModal('joinModal')">

                                Daftar Nasabah Baru
                                <i data-lucide="arrow-up-right" width="18"></i>

                            </button>

                            <a href="{{ route('login') }}"
                               class="btn btn-outline">

                                Masuk Dashboard

                            </a>

                        @else

                            <a href="{{ route('dashboard') }}"
                               class="btn btn-lime">

                                Buka Dashboard
                                <i data-lucide="arrow-right" width="18"></i>

                            </a>

                        @endguest

                    </div>

                </div>

            </div>

        </section>

    </main>

    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer>

        <div class="container">

            <div class="footer-grid">

                <div>

                    <a href="#beranda" class="brand">

                        <img src="{{ asset('images/logo_bsd.png') }}"
                             alt="Logo Bank Sampah Digital"
                             class="brand-logo">

                        <div class="brand-name">
                            Bank Sampah Digital
                        </div>

                    </a>

                    <p>
                        Beri nilai baru pada setiap sampah terpilah.
                        Ekosistem pengelolaan sampah terintegrasi
                        untuk lingkungan yang lebih bersih
                        dan berkelanjutan.
                    </p>

                    <p>{{ $bankLocation['address'] }}</p>

                </div>

                <div class="footer-links">

                    <h4>JELAJAHI</h4>

                    <a href="#cara-kerja">Cara Kerja Bank Sampah</a>
                    <a href="#lokasi">Lokasi Drop-Point</a>
                    <a href="#katalog">Katalog &amp; Poin Sampah</a>
                    <a href="#hadiah">Katalog Penukaran Hadiah</a>

                </div>

                <div class="footer-links">

                    <h4>AKSES PORTAL</h4>

                    <a href="{{ $portalUrl }}">Portal Petugas Admin</a>
                    <a href="{{ $portalUrl }}">Portal Nasabah</a>

                    <a href="#katalog"
                       onclick="event.preventDefault(); openModal('guideModal')">

                        Panduan Pemilahan

                    </a>

                </div>

            </div>

            <div class="footer-bottom">

                &copy; {{ date('Y') }} Bank Sampah Digital.
                Langkah kecil untuk masa depan besar.

            </div>

        </div>

    </footer>

    <!-- =====================================
         REGISTRATION PREVIEW
    ====================================== -->

    <dialog id="joinModal"
            aria-labelledby="joinTitle">

        <div class="modal-header">

            <h2 id="joinTitle">Daftar Nasabah Baru</h2>

            <button type="button"
                    class="modal-close"
                    aria-label="Tutup"
                    onclick="closeModal('joinModal')">

                <i data-lucide="x"></i>

            </button>

        </div>

        <p class="small-text">
            Mulai perjalanan hijaumu dan kumpulkan
            poin dari setiap sampah terpilah.
        </p>

        <div class="demo-dashboard">

            <small>PREVIEW DASHBOARD NASABAH</small>

            <h3 style="margin-top:12px">
                Halo, Eco Warrior! 🌱
            </h3>

            <p style="margin-top:15px">
                Saldo Poin Contoh
            </p>

            <strong>750 Poin</strong>

            <div class="demo-progress">
                <div style="width:75%"></div>
            </div>

            <small>75% menuju target contoh 1.000 poin</small>

        </div>

        <button type="button"
                class="btn btn-outline full-width"
                style="margin-bottom:18px"
                onclick="closeModal('joinModal'); openModal('demoModal')">

            <i data-lucide="play-circle" width="18"></i>
            Coba Dashboard Interaktif

        </button>

        <div class="guide-box">

            <strong>Bagaimana cara bergabung?</strong>

            <p style="font-size:13px; margin-top:10px">

                Datang ke Bank Sampah Digital di Sumbersari,
                Jember, untuk menghubungi petugas dan melakukan
                pendaftaran akun nasabah.

                Setelah akun aktif, kamu dapat masuk menggunakan
                email dan password atau akun Google yang terdaftar.

            </p>

        </div>

        <a href="#lokasi"
           onclick="closeModal('joinModal')"
           class="btn btn-primary full-width">

            <i data-lucide="map-pin" width="18"></i>
            Lihat Lokasi Bank Sampah

        </a>

        <a href="{{ $portalUrl }}"
           class="btn btn-outline full-width"
           style="margin-top:12px">

            Sudah Punya Akun? Masuk

        </a>

    </dialog>

    <!-- =====================================
         LIVE DEMO
    ====================================== -->

    <dialog id="demoModal"
            aria-labelledby="demoTitle">

        <div class="modal-header">

            <h2 id="demoTitle">Live Demo Nasabah</h2>

            <button type="button"
                    class="modal-close"
                    aria-label="Tutup"
                    onclick="closeModal('demoModal')">

                <i data-lucide="x"></i>

            </button>

        </div>

        <p class="small-text">

            Rasakan bagaimana sistem bekerja
            sebelum kamu memiliki akun nasabah.

        </p>

        <div class="demo-dashboard">

            <small>DEMO ACCOUNT</small>

            <h3 style="margin-top:12px">
                Halo, Eco Warrior!
            </h3>

            <p style="margin-top:15px">
                Saldo Poin Simulasi
            </p>

            <strong id="demoBalance">456 Poin</strong>

            <div class="demo-progress">
                <div id="demoProgress" style="width:45.6%"></div>
            </div>

            <small id="demoMessage" aria-live="polite">
                Target contoh: 1.000 Poin
            </small>

            <p style="margin-top:15px; font-size:13px">
                Total Setoran:
                <b id="demoDeposits">2 Kali</b>
            </p>

            <p style="font-size:13px">
                Hadiah Ditukar:
                <b id="demoRewards">0 Hadiah</b>
            </p>

        </div>

        <button type="button"
                class="btn btn-primary full-width"
                onclick="simulateDeposit()">

            <i data-lucide="plus-circle" width="18"></i>
            Simulasi Setoran +100 Poin

        </button>

        <button type="button"
                class="btn btn-outline full-width"
                style="margin-top:12px"
                onclick="simulateReward()">

            <i data-lucide="gift" width="18"></i>
            Simulasi Tukar Hadiah -500 Poin

        </button>

        <button type="button"
                class="btn btn-outline full-width"
                style="margin-top:12px"
                onclick="resetDemo()">

            <i data-lucide="refresh-cw" width="18"></i>
            Reset Demo

        </button>

        <p class="small-text">

            Demo menggunakan data contoh dan tidak mengubah
            saldo, stok hadiah, atau transaksi pada database.

        </p>

    </dialog>

    <!-- =====================================
         SORTING GUIDE
    ====================================== -->

    <dialog id="guideModal"
            aria-labelledby="guideTitle">

        <div class="modal-header">

            <h2 id="guideTitle">Panduan Memilah Sampah</h2>

            <button type="button"
                    class="modal-close"
                    aria-label="Tutup"
                    onclick="closeModal('guideModal')">

                <i data-lucide="x"></i>

            </button>

        </div>

        <div class="guide-box">

            <strong style="color:#15803D">
                Panduan Sampah Terpilah
            </strong>

            <ul>

                <li>
                    Bersihkan botol dan gelas plastik
                    dari sisa cairan.
                </li>

                <li>
                    Pisahkan kardus, kertas HVS,
                    koran, buku, dan karton.
                </li>

                <li>
                    Pisahkan kaleng aluminium, besi,
                    tembaga, dan logam lainnya.
                </li>

                <li>
                    Pisahkan botol kaca. Untuk pecahan kaca,
                    gunakan wadah kokoh tertutup dan beri label.
                </li>

                <li>
                    Pisahkan pakaian bekas dan ban bekas.
                </li>

            </ul>

        </div>

        <div class="guide-box guide-danger">

            <strong style="color:#B91C1C">
                Hindari Mencampurkan
            </strong>

            <ul>
                <li>Sisa makanan basah.</li>
                <li>Popok dan tisu bekas.</li>
                <li>Limbah medis dan B3 berbahaya.</li>
                <li>Sampah yang terkontaminasi bahan berbahaya.</li>
            </ul>

        </div>

        <p class="small-text">
            Periksa katalog aktif dan konfirmasi kepada petugas
            untuk ketentuan penerimaan sampah.
        </p>

        <button type="button"
                class="btn btn-primary full-width"
                style="margin-top:15px"
                onclick="closeModal('guideModal')">

            Mengerti

        </button>

    </dialog>

    <!-- =====================================
         EXTERNAL LIBRARIES
    ====================================== -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    <!-- =====================================
         MAIN JAVASCRIPT
    ====================================== -->

    <script>

        // HELPER FUNCTIONS

        const get = id => document.getElementById(id);

        const formatNumber = number =>
            number.toLocaleString('id-ID');

        const bankLocation =
            {{ \Illuminate\Support\Js::from($bankLocation) }};

        const minimumRewardPoints =
            {{ \Illuminate\Support\Js::from($minimumRewardPoints) }};

        const BANK_COORDINATES = [
            bankLocation.latitude,
            bankLocation.longitude
        ];

        const BANK_ZOOM = 17;

        if (window.lucide) {
            window.lucide.createIcons();
        }


        // =====================================
        // MOBILE NAVIGATION
        // =====================================

        function toggleMenu() {

            const isOpen = get('navLinks')
                .classList.toggle('open');

            document.querySelector('.menu-toggle')
                .setAttribute('aria-expanded', String(isOpen));

        }

        function closeMenu() {

            get('navLinks').classList.remove('open');

            document.querySelector('.menu-toggle')
                .setAttribute('aria-expanded', 'false');

        }

        document.querySelectorAll('.nav-links a')
            .forEach(link => {

                link.addEventListener('click', closeMenu);

            });

        document.addEventListener('click', event => {

            if (!event.target.closest('.navbar')) {
                closeMenu();
            }

        });

        document.addEventListener('keydown', event => {

            if (event.key === 'Escape') {
                closeMenu();
            }

        });


        // =====================================
        // ACTIVE NAVIGATION
        // =====================================

        const navigationLinks = Array.from(

            document.querySelectorAll(
                '.nav-links a[href^="#"]:not(.mobile-auth)'
            )

        ).filter(link => link.getAttribute('href') !== '#');

        const navigationSections = navigationLinks

            .map(link => document.querySelector(
                link.getAttribute('href')
            ))

            .filter(Boolean);

        function updateActiveNavigation() {

            let currentSection = 'beranda';

            navigationSections.forEach(section => {

                if (section.getBoundingClientRect().top <= 160) {

                    currentSection = section.id;

                }

            });

            navigationLinks.forEach(link => {

                if (
                    link.getAttribute('href') ===
                    '#' + currentSection
                ) {

                    link.setAttribute('aria-current', 'location');

                } else {

                    link.removeAttribute('aria-current');

                }

            });

        }

        let scrollTicking = false;

        window.addEventListener('scroll', () => {

            if (scrollTicking) return;

            scrollTicking = true;

            requestAnimationFrame(() => {

                updateActiveNavigation();

                scrollTicking = false;

            });

        }, { passive: true });

        window.addEventListener(
            'resize',
            updateActiveNavigation
        );


        // =====================================
        // DYNAMIC POINT CALCULATOR
        // =====================================

        function calculatePoints() {

            const rate = Number(get('wasteType').value) || 0;

            const weight = Math.min(
                50,
                Math.max(
                    0,
                    Number(get('weight').value) || 0
                )
            );

            const points = Math.floor(rate * weight);

            get('pointResult').textContent =
                formatNumber(points);

            get('rateText').textContent =
                formatNumber(rate) + ' Poin / Kg';

            if (get('wasteType').disabled) {

                get('rewardMessage').textContent =
                    'Belum ada jenis sampah aktif.';

                return;

            }

            if (minimumRewardPoints === null) {

                get('rewardMessage').textContent =
                    'Belum ada hadiah dengan stok tersedia.';

                return;

            }

            if (points >= minimumRewardPoints) {

                get('rewardMessage').textContent =
                    'Estimasi poin mencapai target hadiah termurah!';

            } else {

                const remaining = minimumRewardPoints - points;

                get('rewardMessage').textContent =
                    'Butuh ' + formatNumber(remaining) +
                    ' poin lagi untuk mencapai target hadiah termurah.';

            }

        }

        function syncWeight() {

            const input = get('weight');

            const value = Math.min(
                50,
                Math.max(
                    0,
                    Number(input.value) || 0
                )
            );

            get('weightRange').value = value;

            if (input.value !== '') {
                input.value = value;
            }

            calculatePoints();

        }

        function syncRange() {

            get('weight').value =
                get('weightRange').value;

            calculatePoints();

        }


        // =====================================
        // WASTE CATEGORY FILTER
        // =====================================

        function filterWaste(category, button) {

            document.querySelectorAll('.filter-btn')
                .forEach(item => {

                    item.classList.remove('active');

                    item.setAttribute('aria-pressed', 'false');

                });

            button.classList.add('active');

            button.setAttribute('aria-pressed', 'true');

            let visibleCount = 0;

            document.querySelectorAll('.waste-card')
                .forEach(card => {

                    const isVisible =
                        category === 'all' ||
                        card.dataset.category === category;

                    card.hidden = !isVisible;

                    if (isVisible) {
                        visibleCount++;
                    }

                });

            get('emptyCategory').hidden =
                visibleCount > 0 || category === 'all';

        }


        // =====================================
        // MODALS
        // =====================================

        function openModal(id) {

            closeMenu();

            const dialog = get(id);

            if (dialog && !dialog.open) {

                dialog.showModal();

            }

        }

        function closeModal(id) {

            const dialog = get(id);

            if (dialog && dialog.open) {

                dialog.close();

            }

        }

        document.querySelectorAll('dialog')
            .forEach(dialog => {

                dialog.addEventListener('click', event => {

                    if (event.target !== dialog) return;

                    const rect = dialog.getBoundingClientRect();

                    const outside =
                        event.clientX < rect.left ||
                        event.clientX > rect.right ||
                        event.clientY < rect.top ||
                        event.clientY > rect.bottom;

                    if (outside) {

                        dialog.close();

                    }

                });

            });


        // =====================================
        // LIVE DEMO
        // =====================================

        let demoPoints = 456;
        let demoDepositCount = 2;
        let demoRewardCount = 0;

        function updateDemo(message) {

            get('demoBalance').textContent =
                formatNumber(demoPoints) + ' Poin';

            get('demoProgress').style.width =
                Math.min(demoPoints / 1000 * 100, 100) + '%';

            get('demoMessage').textContent = message;

            get('demoDeposits').textContent =
                demoDepositCount + ' Kali';

            get('demoRewards').textContent =
                demoRewardCount + ' Hadiah';

        }

        function simulateDeposit() {

            demoPoints += 100;

            demoDepositCount++;

            updateDemo(

                demoPoints >= 1000
                    ? 'Selamat! Target contoh tercapai.'
                    : 'Setoran simulasi berhasil. +100 Poin!'

            );

        }

        function simulateReward() {

            if (demoPoints < 500) {

                updateDemo('Poin simulasi belum cukup.');

                return;

            }

            demoPoints -= 500;

            demoRewardCount++;

            updateDemo('Penukaran hadiah simulasi berhasil!');

        }

        function resetDemo() {

            demoPoints = 456;
            demoDepositCount = 2;
            demoRewardCount = 0;

            updateDemo('Target contoh: 1.000 Poin');

        }


        // =====================================
        // SCROLL REVEAL ANIMATION
        // =====================================

        if ('IntersectionObserver' in window) {

            const observer = new IntersectionObserver(

                entries => {

                    entries.forEach(entry => {

                        if (entry.isIntersecting) {

                            entry.target.classList.add('visible');

                            observer.unobserve(entry.target);

                        }

                    });

                },

                { threshold: 0.08 }

            );

            document.querySelectorAll('.reveal')
                .forEach(element => {

                    observer.observe(element);

                });

        }


        // =====================================
        // INTERACTIVE MAP
        // =====================================

        let map = null;
        let bankMarker = null;
        let userMarker = null;
        let accuracyCircle = null;
        let distanceLine = null;

        function initializeMap() {

            if (!window.L) {

                get('mapStatus').textContent =
                    'Peta gagal dimuat. Periksa koneksi internet.';

                return;

            }

            try {

                map = L.map('map', {

                    scrollWheelZoom: false,
                    zoomControl: true

                }).setView(
                    BANK_COORDINATES,
                    BANK_ZOOM
                );

                const tiles = L.tileLayer(

                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',

                    {

                        maxZoom: 19,

                        attribution:
                            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'

                    }

                ).addTo(map);

                tiles.on('tileerror', () => {

                    get('mapStatus').textContent =
                        'Sebagian peta gagal dimuat. Periksa koneksi internet.';

                });

                // CUSTOM BANK MARKER

                const markerContent = document.createElement('div');

                markerContent.className = 'bank-marker';

                const markerLogo = document.createElement('img');

                markerLogo.src = bankLocation.logo;

                markerLogo.alt = '';

                markerContent.appendChild(markerLogo);

                const bankIcon = L.divIcon({

                    className: 'bank-map-icon',

                    html: markerContent,

                    iconSize: [46, 46],

                    iconAnchor: [23, 46],

                    popupAnchor: [0, -45]

                });

                // MAP POPUP

                const popupContent = document.createElement('div');

                popupContent.className = 'bank-popup';

                const popupLogo = document.createElement('img');

                popupLogo.src = bankLocation.logo;

                popupLogo.alt = 'Logo Bank Sampah Digital';

                const popupTitle = document.createElement('strong');

                popupTitle.textContent = bankLocation.name;

                const popupAddress = document.createElement('p');

                popupAddress.textContent = bankLocation.address;

                const popupHours = document.createElement('span');

                popupHours.className = 'bank-popup-hours';

                popupHours.textContent = bankLocation.hours;

                popupContent.append(
                    popupLogo,
                    popupTitle,
                    popupAddress,
                    popupHours
                );

                // PERMANENT BANK MARKER

                bankMarker = L.marker(

                    BANK_COORDINATES,

                    {

                        icon: bankIcon,

                        title: bankLocation.name,

                        alt: bankLocation.name

                    }

                ).addTo(map);

                bankMarker.bindPopup(popupContent);

                bankMarker.openPopup();

                map.on('click', () => {

                    map.scrollWheelZoom.enable();

                });

                map.getContainer().addEventListener(
                    'mouseleave',
                    () => {

                        map.scrollWheelZoom.disable();

                    }
                );

                if ('ResizeObserver' in window) {

                    const mapResizeObserver =
                        new ResizeObserver(() => {

                            map.invalidateSize({
                                pan: false
                            });

                        });

                    mapResizeObserver.observe(get('map'));

                }

            } catch (error) {

                get('mapStatus').textContent =
                    'Peta belum dapat ditampilkan.';

                console.error('Map error:', error);

            }

        }


        // =====================================
        // FOCUS BANK LOCATION
        // =====================================

        function focusBankLocation() {

            if (!map || !bankMarker) {

                get('mapStatus').textContent =
                    'Peta belum tersedia.';

                return;

            }

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            map.invalidateSize();

            map.closePopup();

            if (reducedMotion) {

                map.setView(
                    BANK_COORDINATES,
                    BANK_ZOOM,
                    { animate: false }
                );

                bankMarker.openPopup();

            } else {

                if (
                    map.getCenter().distanceTo(BANK_COORDINATES) < 1 &&
                    map.getZoom() === BANK_ZOOM
                ) {

                    bankMarker.openPopup();

                } else {

                    map.once('moveend', () => {

                        bankMarker.openPopup();

                    });

                    map.flyTo(
                        BANK_COORDINATES,
                        BANK_ZOOM,
                        { duration: 1.4 }
                    );

                }

            }

            get('mapStatus').textContent =
                'Peta difokuskan ke lokasi Bank Sampah Digital.';

        }


        // =====================================
        // FORMAT DISTANCE
        // =====================================

        function formatDistance(meters) {

            if (meters < 1000) {

                return formatNumber(Math.round(meters)) + ' m';

            }

            return (meters / 1000).toLocaleString('id-ID', {

                minimumFractionDigits: 2,
                maximumFractionDigits: 2

            }) + ' km';

        }


        // =====================================
        // USER GEOLOCATION
        // =====================================

        function findMyLocation() {

            const status = get('mapStatus');

            const button = get('locationButton');

            if (!map || !bankMarker) {

                status.textContent = 'Peta belum tersedia.';

                return;

            }

            if (!window.isSecureContext) {

                status.textContent =
                    'Fitur lokasi memerlukan HTTPS atau localhost.';

                return;

            }

            if (!navigator.geolocation) {

                status.textContent =
                    'Browser tidak mendukung fitur lokasi.';

                return;

            }

            button.disabled = true;

            status.textContent =
                'Sedang mencari lokasi perangkatmu...';

            navigator.geolocation.getCurrentPosition(

                function(position) {

                    try {

                        const userCoordinates = [

                            position.coords.latitude,

                            position.coords.longitude

                        ];

                        const accuracy = position.coords.accuracy;

                        if (userMarker) {
                            map.removeLayer(userMarker);
                        }

                        if (accuracyCircle) {
                            map.removeLayer(accuracyCircle);
                        }

                        if (distanceLine) {
                            map.removeLayer(distanceLine);
                        }

                        const visitorIcon = L.divIcon({

                            className: 'user-map-icon',

                            html: '<div class="user-marker-dot"></div>',

                            iconSize: [20, 20],

                            iconAnchor: [10, 10],

                            popupAnchor: [0, -14]

                        });

                        userMarker = L.marker(

                            userCoordinates,

                            {

                                icon: visitorIcon,

                                title: 'Lokasi Kamu',

                                alt: 'Lokasi Kamu'

                            }

                        ).addTo(map);

                        userMarker.bindPopup(
                            '<strong>Lokasi Kamu</strong><br>' +
                            'Posisi berdasarkan lokasi perangkat.'
                        );

                        accuracyCircle = L.circle(

                            userCoordinates,

                            {

                                radius: accuracy,

                                color: '#2563EB',

                                weight: 1,

                                fillColor: '#60A5FA',

                                fillOpacity: 0.12

                            }

                        ).addTo(map);

                        const distance = map.distance(

                            userCoordinates,

                            BANK_COORDINATES

                        );

                        get('distanceValue').textContent =
                            formatDistance(distance);

                        distanceLine = L.polyline(

                            [userCoordinates, BANK_COORDINATES],

                            {

                                color: '#15803D',

                                weight: 3,

                                opacity: 0.8,

                                dashArray: '8, 10',

                                interactive: false

                            }

                        ).addTo(map);

                        const bounds = L.latLngBounds([

                            userCoordinates,

                            BANK_COORDINATES

                        ]);

                        const reducedMotion = window.matchMedia(
                            '(prefers-reduced-motion: reduce)'
                        ).matches;

                        map.invalidateSize();

                        map.closePopup();

                        map.fitBounds(bounds, {

                            padding: [55, 55],

                            maxZoom: 17,

                            animate: !reducedMotion

                        });

                        status.textContent =
                            'Lokasi ditemukan. Akurasi sekitar ' +
                            Math.round(accuracy) +
                            ' meter. Jarak dihitung secara garis lurus.';

                    } catch (error) {

                        status.textContent =
                            'Lokasi ditemukan, tetapi gagal ditampilkan.';

                        console.error('Location error:', error);

                    } finally {

                        button.disabled = false;

                    }

                },

                function(error) {

                    const messages = {

                        1: 'Izin lokasi ditolak. Aktifkan izin browser.',

                        2: 'Lokasi tidak tersedia. Periksa GPS perangkat.',

                        3: 'Pencarian lokasi terlalu lama. Coba kembali.'

                    };

                    status.textContent =
                        messages[error.code] ||
                        'Lokasi gagal ditemukan.';

                    button.disabled = false;

                },

                {

                    enableHighAccuracy: true,

                    timeout: 15000,

                    maximumAge: 0

                }

            );

        }


        // =====================================
        // INITIALIZE WEBSITE
        // =====================================

        calculatePoints();

        updateActiveNavigation();

        initializeMap();

    </script>

    <!-- PREMIUM ANIMATION V4 -->

    <script src="{{ asset('js/landing.js') }}"></script>

</body>

</html>

