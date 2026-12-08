@extends('layouts.app')

@section('title', $wasteCategory->exists ? 'Edit Kategori Sampah' : 'Tambah Kategori Sampah')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('waste-categories.index') }}"
           class="text-sm text-emerald-700 hover:text-emerald-900 font-semibold">
            ← Kembali ke Kategori Sampah
        </a>

        <p class="text-sm text-emerald-700 font-semibold mt-5">MANAJEMEN DATA</p>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800 mt-1">
            {{ $wasteCategory->exists ? 'Edit Kategori Sampah' : 'Tambah Kategori Sampah' }}
        </h1>
        <p class="text-sm text-slate-500 mt-2">
            Isi nama dan deskripsi kategori untuk mengelompokkan jenis sampah.
        </p>
    </div>

    {{-- FORM --}}
    <div class="bg-white border border-[#E5ECE8] rounded-2xl shadow-sm p-5 md:p-8">
        <form method="POST"
              action="{{ $wasteCategory->exists
                    ? route('waste-categories.update', $wasteCategory)
                    : route('waste-categories.store') }}"
              class="space-y-6">
            @csrf

            @if($wasteCategory->exists)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input id="name"
                       type="text"
                       name="name"
                       value="{{ old('name', $wasteCategory->name) }}"
                       required
                       maxlength="100"
                       placeholder="Contoh: Plastik"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                    Deskripsi
                </label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          maxlength="1000"
                          placeholder="Tuliskan keterangan kategori sampah..."
                          class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('description', $wasteCategory->description) }}</textarea>
                @error('description')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-[#F7FAF8] border border-[#E5ECE8] rounded-xl p-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           @checked(old('is_active', $wasteCategory->is_active ?? true))
                           class="w-5 h-5 mt-0.5 accent-emerald-700">
                    <span>
                        <span class="block font-semibold text-slate-700 text-sm">Aktifkan Kategori</span>
                        <span class="block text-xs text-slate-500 mt-1">
                            Kategori aktif tersedia untuk pengelompokan jenis sampah dan ditampilkan pada katalog publik jika memiliki jenis sampah aktif.
                        </span>
                    </span>
                </label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('waste-categories.index') }}"
                   class="text-center px-5 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold shadow-sm transition">
                    {{ $wasteCategory->exists ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
