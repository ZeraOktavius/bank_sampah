@extends('layouts.app')

@section('title', 'Kebijakan Cookies')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <section class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm md:p-9">
        <p class="mb-2 text-xs font-bold uppercase tracking-[.18em] text-emerald-700">Privasi Pengguna</p>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">Kebijakan Cookies</h1>
        <p class="mt-3 text-sm leading-7 text-slate-600">Halaman ini menjelaskan penggunaan cookies pada Sistem Informasi Bank Sampah Digital.</p>
        <p class="mt-2 text-xs text-slate-400">Terakhir diperbarui: Desember 2026</p>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
        <h2 class="text-lg font-bold text-slate-800">1. Apa itu cookies?</h2>
        <p class="mt-2 text-sm leading-7 text-slate-600">Cookies adalah data berukuran kecil yang disimpan oleh browser ketika pengguna mengakses website. Cookies dapat membantu website mengingat sesi dan pilihan pengguna.</p>

        <h2 class="mt-6 text-lg font-bold text-slate-800">2. Cookies yang diperlukan</h2>
        <p class="mt-2 text-sm leading-7 text-slate-600">Aplikasi dapat menggunakan cookies yang diperlukan untuk menjaga sesi pengguna, mendukung proses autentikasi, melindungi permintaan formulir, dan menjalankan fungsi keamanan Laravel. Cookies yang diperlukan tidak dapat dinonaktifkan melalui pengaturan persetujuan karena tanpanya sebagian fungsi inti aplikasi mungkin tidak berjalan.</p>

        <h2 class="mt-6 text-lg font-bold text-slate-800">3. Cookies preferensi dan analitik</h2>
        <p class="mt-2 text-sm leading-7 text-slate-600">Kategori preferensi dan analitik disediakan sebagai pilihan persetujuan untuk penggunaan fitur opsional apabila fitur tersebut diterapkan. Persetujuan pada kategori ini tidak dengan sendirinya mengaktifkan layanan pelacakan pihak ketiga. Jika layanan opsional ditambahkan, pengguna akan diberi informasi yang sesuai mengenai tujuan dan penyedia layanannya.</p>

        <h2 class="mt-6 text-lg font-bold text-slate-800">4. Mengelola pilihan cookies</h2>
        <p class="mt-2 text-sm leading-7 text-slate-600">Saat banner ditampilkan, pengguna dapat memilih menerima semua kategori opsional, hanya menggunakan cookies wajib, atau mengatur pilihan secara terpisah. Pilihan disimpan pada browser agar banner tidak muncul setiap kali halaman dibuka. Pengguna juga dapat menghapus cookies melalui pengaturan browser.</p>

        <h2 class="mt-6 text-lg font-bold text-slate-800">5. Perubahan kebijakan</h2>
        <p class="mt-2 text-sm leading-7 text-slate-600">Kebijakan ini dapat diperbarui apabila terdapat perubahan pada fitur, teknologi, atau kebutuhan pengelolaan aplikasi. Perubahan penting akan diinformasikan melalui aplikasi.</p>

        <div class="mt-8 rounded-2xl bg-emerald-50 p-4 text-sm leading-6 text-emerald-900">Catatan: Bank Sampah Digital merupakan proyek pengembangan akademik. Penggunaan cookies dan layanan pihak ketiga pada versi implementasi harus disesuaikan dengan konfigurasi aplikasi yang benar-benar diaktifkan.</div>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('landing') }}" class="mt-6 inline-flex rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-800">Kembali</a>
    </section>
</div>
@endsection
