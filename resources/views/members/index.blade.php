
@extends('layouts.app')

@section('title', 'Data Nasabah')

@section('content')
<div class="flex justify-between items-center mb-5">
    <h1 class="text-2xl font-bold">Data Nasabah</h1>
    <a class="bg-emerald-700 text-white px-4 py-2 rounded-lg"
       href="{{ route('members.create') }}">
        + Tambah Nasabah
    </a>
</div>

<div class="bg-white rounded-xl p-4 overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b text-left">
                <th class="p-2">Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Saldo Poin</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($members as $m)
            <tr class="border-b">
                <td class="p-2">{{ $m->name }}</td>
                <td>{{ $m->email }}</td>
                <td>{{ $m->phone ?? '—' }}</td>
                <td>{{ number_format($m->points_balance, 0, ',', '.') }}</td>

                <td>
                    @if($m->is_active)
                        <span class="text-green-700 font-semibold">Aktif</span>
                    @else
                        <span class="text-red-600 font-semibold">Nonaktif</span>
                    @endif
                </td>

                <td class="py-3">
                    <div class="flex gap-3 items-center">
                        <a class="text-blue-700"
                           href="{{ route('members.edit', $m) }}">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('members.toggle-status', $m) }}"
                              onsubmit="return confirm('Yakin ingin mengubah status akun nasabah ini?')">
                            @csrf
                            @method('PATCH')

                            @if($m->is_active)
                                <button type="submit" class="text-red-600">
                                    Nonaktifkan
                                </button>
                            @else
                                <button type="submit" class="text-green-700">
                                    Aktifkan
                                </button>
                            @endif
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-4 text-center">
                    Belum ada nasabah.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $members->links() }}
</div>
@endsection
