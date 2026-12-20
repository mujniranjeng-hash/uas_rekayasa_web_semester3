@extends('layouts.app')

@section('title', 'Daftar Poli')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 border border-teal-100">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Poli</h1>
            <p class="text-sm text-gray-500">Kelola data poliklinik KlinikQ.</p>
        </div>
        <a href="{{ route('poli.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition-all">
            <span>➕</span> Tambah Poli
        </a>
    </div>

    {{-- Form pencarian --}}
    <form method="GET" action="{{ route('poli.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama poli..."
            class="flex-1 rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5 transition">
        <button type="submit"
            class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-medium px-6 py-2.5 rounded-xl shadow transition">
            Cari
        </button>
    </form>

    {{-- Tabel --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gradient-to-r from-teal-500 to-cyan-600 text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">ID</th>
                    <th class="px-4 py-3 text-left font-semibold">Nama Poli</th>
                    <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
                    <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($polis as $poli)
                <tr class="hover:bg-teal-50/50 transition">
                    <td class="px-4 py-3 text-gray-700">{{ $poli->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $poli->nama_poli }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $poli->deskripsi ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('poli.show', $poli->id) }}"
                                class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                            <a href="{{ route('poli.edit', $poli->id) }}"
                                class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                            <form method="POST" action="{{ route('poli.destroy', $poli->id) }}"
                                onsubmit="return confirm('Yakin ingin menghapus poli ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                        Belum ada data poli.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection