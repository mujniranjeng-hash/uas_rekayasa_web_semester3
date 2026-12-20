@extends('layouts.app')

@section('title', 'Daftar Jadwal')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Jadwal</h1>
            <p class="text-sm text-gray-500">Kelola jadwal praktik dokter.</p>
        </div>
        <a href="{{ route('jadwal.create') }}"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition-all">
            <span>➕</span> Tambah Jadwal
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gradient-to-r from-teal-500 to-cyan-600 text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">ID</th>
                    <th class="px-4 py-3 text-left font-semibold">Dokter</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-4 py-3 text-left font-semibold">Jam</th>
                    <th class="px-4 py-3 text-left font-semibold">Kuota</th>
                    <th class="px-4 py-3 text-left font-semibold">Terisi</th>
                    <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($jadwals as $jadwal)
                <tr class="hover:bg-teal-50/50 transition">
                    <td class="px-4 py-3 text-gray-700">{{ $jadwal->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $jadwal->dokter->nama_dokter ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $jadwal->tanggal }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $jadwal->kuota }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $jadwal->terisi }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('jadwal.show', $jadwal->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                            <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                            <form method="POST" action="{{ route('jadwal.destroy', $jadwal->id) }}" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-400">Belum ada data jadwal.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $jadwals->links() }}</div>
</div>
@endsection