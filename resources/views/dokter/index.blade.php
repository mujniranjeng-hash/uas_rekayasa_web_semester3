@extends('layouts.app')

@section('title', 'Daftar Dokter')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Dokter</h1>
            <p class="text-sm text-gray-500">Kelola data dokter KlinikQ.</p>
        </div>
        <a href="{{ route('dokter.create') }}"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition-all">
            <span>➕</span> Tambah Dokter
        </a>
    </div>

    <form method="GET" action="{{ route('dokter.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama dokter..."
            class="flex-1 rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5 transition">
        <button type="submit"
            class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-medium px-6 py-2.5 rounded-xl shadow transition">
            Cari
        </button>
    </form>

    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gradient-to-r from-teal-500 to-cyan-600 text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">ID</th>
                    <th class="px-4 py-3 text-left font-semibold">Nama Dokter</th>
                    <th class="px-4 py-3 text-left font-semibold">Poli</th>
                    <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($dokters as $dokter)
                <tr class="hover:bg-teal-50/50 transition">
                    <td class="px-4 py-3 text-gray-700">{{ $dokter->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $dokter->nama_dokter }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $dokter->poli->nama_poli ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('dokter.show', $dokter->id) }}"
                                class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                            <a href="{{ route('dokter.edit', $dokter->id) }}"
                                class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                            <form method="POST" action="{{ route('dokter.destroy', $dokter->id) }}"
                                onsubmit="return confirm('Yakin ingin menghapus dokter ini?')" class="inline">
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
                        Belum ada data dokter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $dokters->links() }}
    </div>
</div>
@endsection