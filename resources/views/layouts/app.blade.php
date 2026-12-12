<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0d5132">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_bsd.png') }}">
    <title>@yield('title', 'Bank Sampah Digital') · BSD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app-premium.css') }}">
    <script defer src="{{ asset('js/app-premium.js') }}"></script>
    @stack('styles')
</head>
<body>
@if(auth()->check())
    @php($isAdmin = auth()->user()->isAdmin())
    <div class="app-shell">
        <div class="sidebar-backdrop" data-sidebar-backdrop></div>
        <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" class="brand-lockup">
                <span class="brand-logo"><img src="{{ asset('images/logo_bsd.png') }}" alt="Logo Bank Sampah Digital"></span>
                <span>
                    <span class="brand-name">Bank Sampah Digital</span>
                    <span class="brand-caption">Kelola · Pilah · Bertumbuh</span>
                </span>
            </a>

            <span class="role-chip">{{ $isAdmin ? 'Panel Petugas' : 'Area Nasabah' }}</span>

            <nav class="side-nav" aria-label="Menu aplikasi">
                <div class="nav-section">
                    <p class="nav-label">Workspace</p>
                    <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="side-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span><span>Dashboard</span><span class="side-arrow">›</span>
                    </a>
                </div>

                @if($isAdmin)
                    <div class="nav-section">
                        <p class="nav-label">Operasional</p>
                        <a href="{{ route('deposits.index') }}" class="side-link {{ request()->routeIs('deposits.*') ? 'active' : '' }}">
                            <span class="side-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5"/><path d="M4.8 9a7.5 7.5 0 0 1 12.6-2L20 12M4 17v-5h5"/><path d="M19.2 15a7.5 7.5 0 0 1-12.6 2L4 12"/></svg></span><span>Setoran Sampah</span>
                        </a>
                        <a href="{{ route('members.index') }}" class="side-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                            <span class="side-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span><span>Data Nasabah</span>
                        </a>
                    </div>
                    <div class="nav-section">
                        <p class="nav-label">Master Data</p>
                        <a href="{{ route('waste-categories.index') }}" class="side-link {{ request()->routeIs('waste-categories.*') ? 'active' : '' }}">
                            <span class="side-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg></span><span>Kategori Sampah</span>
                        </a>
                        <a href="{{ route('waste-types.index') }}" class="side-link {{ request()->routeIs('waste-types.*') ? 'active' : '' }}">
                            <span class="side-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22V11"/><path d="M12 11C7 11 5 8 5 5c4 0 7 2 7 6Z"/><path d="M12 15c0-4 2-7 7-7 0 4-2 7-7 7Z"/></svg></span><span>Jenis Sampah</span>
                        </a>
                        <a href="{{ route('rewards.index') }}" class="side-link {{ request()->routeIs('rewards.*') ? 'active' : '' }}">
                            <span class="side-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2.8 14.7 9.3 21.2 12l-6.5 2.7L12 21.2l-2.7-6.5L2.8 12l6.5-2.7L12 2.8Z"/></svg></span><span>Katalog Hadiah</span>
                        </a>
                    </div>
                @endif

                <div class="nav-section">
                    <p class="nav-label">Aktivitas</p>
                    <a href="{{ route('redemptions.index') }}" class="side-link {{ request()->routeIs('redemptions.*') ? 'active' : '' }}">
                        <span class="side-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7h15l-3-3M20 17H5l3 3"/></svg></span><span>{{ $isAdmin ? 'Transaksi Penukaran' : 'Riwayat Penukaran' }}</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar-spacer"></div>
            <div class="sidebar-note">
                <strong>♻ Satu langkah, dampak nyata.</strong>
                <p>Setiap sampah terpilah membantu membangun lingkungan yang lebih bersih.</p>
            </div>
            <div class="sidebar-user">
                <span class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="sidebar-user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ $isAdmin ? 'Petugas Bank Sampah' : 'Nasabah Terdaftar' }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit" title="Keluar" aria-label="Keluar">↗</button>
                </form>
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-menu-button" data-sidebar-toggle aria-label="Buka menu">☰</button>
                    <div>
                        <div class="breadcrumb">Bank Sampah Digital <span aria-hidden="true">/</span> <strong>@yield('title', 'Dashboard')</strong></div>
                    </div>
                </div>
                <div class="topbar-right">
                    <span class="topbar-date" data-live-date></span>
                    <div class="topbar-profile" aria-label="Akun yang sedang masuk">
                        <span class="avatar profile-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="profile-copy">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span class="profile-role"><i aria-hidden="true"></i>{{ $isAdmin ? 'Administrator' : 'Nasabah' }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="page-content">
                @if(session('success'))
                    <div class="flash flash-success" role="status"><span>✓</span><div>{{ session('success') }}</div></div>
                @endif
                @if(session('error'))
                    <div class="flash flash-error" role="alert"><span>!</span><div>{{ session('error') }}</div></div>
                @endif
                @if($errors->any())
                    <div class="flash flash-error" role="alert"><span>!</span><div><strong>Periksa kembali data yang dimasukkan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
                @endif
                @yield('content')
            </main>
            <footer class="app-footer">© {{ date('Y') }} <strong>Bank Sampah Digital</strong> · Kelola sampah, tumbuhkan manfaat.</footer>
        </div>
    </div>
@else
    <div class="auth-shell">
        <header class="guest-header">
            <a href="{{ route('landing') }}" class="guest-brand">
                <span class="brand-logo"><img src="{{ asset('images/logo_bsd.png') }}" alt="Logo BSD"></span>
                <span><strong>Bank Sampah Digital</strong><span>Ubah sampah jadi manfaat</span></span>
            </a>
            <a href="{{ route('landing') }}" class="guest-home">← Kembali ke beranda</a>
        </header>
        <main class="guest-main">
            @if(session('success'))
                <div class="flash flash-success" role="status"><span>✓</span><div>{{ session('success') }}</div></div>
            @endif
            @if($errors->any())
                <div class="flash flash-error" role="alert"><span>!</span><div><strong>Periksa kembali data yang dimasukkan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
            @endif
            @yield('content')
        </main>
        <footer class="guest-footer">© {{ date('Y') }} Bank Sampah Digital · Bersama menjaga bumi.</footer>
    </div>
@endif
@include('partials.cookie-consent')
@stack('scripts')
</body>
</html>
