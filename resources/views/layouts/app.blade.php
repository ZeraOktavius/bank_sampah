<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_bsd.png') }}">
    <title>@yield('title', 'Bank Sampah Digital')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .nav-link {
            transition: all 0.25s ease;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .nav-active {
            background-color: white;
            color: #047857 !important;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .nav-active:hover {
            background-color: #ecfdf5;
        }
    /* Mencegah teks diblok dan diseleksi */
    body {
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* Tetap izinkan input dan textarea dipilih */
    input,
    textarea,
    select,
    [contenteditable="true"] {
        -webkit-user-select: text;
        user-select: text;
    }

    /* Mencegah gambar di-drag */
    img {
        -webkit-user-drag: none;
        user-drag: none;
        pointer-events: auto;
    }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

    {{-- NAVBAR --}}
    <nav class="bg-emerald-800 text-white shadow-lg">

        <div class="max-w-7xl mx-auto px-5">

            <div class="min-h-[76px] flex flex-wrap items-center justify-between gap-4 py-3">

                {{-- IDENTITAS APLIKASI --}}
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 shrink-0">

                    <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center overflow-hidden p-1">
                        <img src="{{ asset('images/logo_bsd.png') }}"
                            alt="Logo Bank Sampah Digital"
                            class="w-full h-full object-contain">
                    </div>

                    <div>
                        <h1 class="font-bold text-lg tracking-wide">
                            Bank Sampah Digital
                        </h1>

                        <p class="text-xs text-emerald-200">
                            Pengelolaan Sampah Terintegrasi
                        </p>
                    </div>

                </a>


                @auth

                    {{-- NAVIGASI FITUR --}}
                    <div class="flex flex-wrap items-center gap-1.5">

                        <span class="hidden xl:block text-[10px] font-bold uppercase tracking-widest text-emerald-300 mr-2">
                            Menu Utama
                        </span>

                        {{-- DASHBOARD --}}
                        <a href="{{ route('dashboard') }}"
                           class="nav-link rounded-lg px-3 py-2 text-sm
                           {{ request()->routeIs('dashboard') ? 'nav-active' : 'text-emerald-50' }}">
                            Dashboard
                        </a>


                        {{-- MENU KHUSUS ADMIN --}}
                        @if(auth()->user()->isAdmin())

                            <a href="{{ route('members.index') }}"
                               class="nav-link rounded-lg px-3 py-2 text-sm
                               {{ request()->routeIs('members.*') ? 'nav-active' : 'text-emerald-50' }}">
                                Nasabah
                            </a>

                            <a href="{{ route('deposits.index') }}"
                               class="nav-link rounded-lg px-3 py-2 text-sm
                               {{ request()->routeIs('deposits.*') ? 'nav-active' : 'text-emerald-50' }}">
                                Setoran
                            </a>

                            <a href="{{ route('waste-types.index') }}"
                               class="nav-link rounded-lg px-3 py-2 text-sm
                               {{ request()->routeIs('waste-types.*') ? 'nav-active' : 'text-emerald-50' }}">
                                Jenis Sampah
                            </a>

                            <a href="{{ route('rewards.index') }}"
                               class="nav-link rounded-lg px-3 py-2 text-sm
                               {{ request()->routeIs('rewards.*') ? 'nav-active' : 'text-emerald-50' }}">
                                Hadiah
                            </a>

                        @endif


                        {{-- PENUKARAN --}}
                        <a href="{{ route('redemptions.index') }}"
                           class="nav-link rounded-lg px-3 py-2 text-sm
                           {{ request()->routeIs('redemptions.*') ? 'nav-active' : 'text-emerald-50' }}">
                            Penukaran
                        </a>

                    </div>


                    {{-- PEMISAH AUTHENTICATION --}}
                    <div class="flex items-center gap-3 border-l border-emerald-600 pl-4">

                        <div class="hidden sm:block text-right">

                            <p class="text-[10px] uppercase tracking-widest text-emerald-300">
                                Login sebagai
                            </p>

                            <p class="text-sm font-semibold text-white">
                                {{ auth()->user()->name }}
                            </p>

                        </div>

                        {{-- AVATAR --}}
                        <div class="w-10 h-10 rounded-full bg-emerald-600 border border-emerald-400 flex items-center justify-center font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        {{-- LOGOUT --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="rounded-lg bg-red-500 hover:bg-red-600 px-3 py-2 text-sm font-semibold text-white transition duration-200">
                                Keluar
                            </button>

                        </form>

                    </div>

                @endauth

            </div>

        </div>

    </nav>


    {{-- KONTEN HALAMAN --}}
    <main class="max-w-7xl mx-auto p-4 md:p-6">

        {{-- NOTIFIKASI SUKSES --}}
        @if(session('success'))

            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 p-4 shadow-sm">
                ✓ {{ session('success') }}
            </div>

        @endif


        {{-- NOTIFIKASI ERROR --}}
        @if($errors->any())

            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 text-red-700 p-4 shadow-sm">

                <ul class="list-disc pl-5">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        @yield('content')

    </main>

</body>
</html>
