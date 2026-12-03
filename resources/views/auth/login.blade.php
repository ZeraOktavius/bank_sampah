
@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="max-w-md mx-auto mt-12 bg-white rounded-xl shadow p-7">
    <h1 class="text-2xl font-bold mb-2">Masuk ke Bank Sampah</h1>
    <p class="text-slate-500 mb-6">
        Gunakan akun petugas atau nasabah.
    </p>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <label class="block">
            Email
            <input class="mt-1 w-full border rounded-lg p-3"
                type="email" name="email"
                value="{{ old('email') }}" required>
        </label>

        <label class="block">
            Password
            <input class="mt-1 w-full border rounded-lg p-3"
                type="password" name="password" required>
        </label>

        <label class="flex gap-2 items-center">
            <input type="checkbox" name="remember" value="1">
            Ingat saya
        </label>

        <button type="submit"
            class="w-full bg-emerald-700 text-white rounded-lg p-3 font-semibold">
            Masuk
        </button>
    </form>

    <div class="flex items-center gap-3 my-5">
        <div class="flex-1 border-t"></div>
        <span class="text-sm text-slate-400">atau</span>
        <div class="flex-1 border-t"></div>
    </div>

    <a href="{{ route('google.redirect') }}"
        class="w-full flex justify-center items-center gap-2 border border-slate-300 rounded-lg p-3 font-semibold hover:bg-slate-50">
        <svg class="w-5 h-5" viewBox="0 0 48 48">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6C44.4 37.96 46.98 31.82 46.98 24.55z"/>
            <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.12.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.52 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.8l-7.73-6c-2.15 1.45-4.9 2.3-8.17 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Masuk dengan Google
    </a>
</div>
@endsection
