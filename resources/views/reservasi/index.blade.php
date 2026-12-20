@extends('layouts.app')

@section('title', 'Daftar Reservasi')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 border border-teal-100">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Reservasi</h1>
            <p class="text-sm text-gray-500">Kelola data reservasi poliklinik.</p>
        </div>

        @if(Auth::user()->role === 'pasien')
        <a href="{{ route('reservasi.create') }}"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition-all">
            <span>➕</span> Buat Reservasi
        </a>
        @endif
    </div>

    @if(Auth::user()->role === 'admin')
    <form method="GET" action="{{ route('reservasi.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama pasien..."
            class="flex-1 rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5 transition">
        <button type="submit"
            class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-medium px-6 py-2.5 rounded-xl shadow transition">
            Cari
        </button>
    </form>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gradient-to-r from-teal-500 to-cyan-600 text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">ID</th>
                    <th class="px-4 py-3 text-left font-semibold">Pasien</th>
                    <th class="px-4 py-3 text-left font-semibold">Dokter</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($reservasis as $reservasi)
                <tr class="hover:bg-teal-50/50 transition">
                    <td class="px-4 py-3 text-gray-700">#{{ $reservasi->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $reservasi->pasien->nama_lengkap ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $reservasi->dokter->nama_dokter ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs
                                @if($reservasi->status === 'menunggu') bg-yellow-100 text-yellow-700
                                @elseif($reservasi->status === 'dikonfirmasi') bg-teal-100 text-teal-700
                                @elseif($reservasi->status === 'selesai') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($reservasi->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 text-xs font-medium">
                            <a href="{{ route('reservasi.show', $reservasi->id) }}"
                                class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">Detail</a>

                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('reservasi.edit', $reservasi->id) }}"
                                class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition">Edit</a>
                            <form method="POST" action="{{ route('reservasi.destroy', $reservasi->id) }}"
                                onsubmit="return confirm('Yakin ingin menghapus reservasi ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">Hapus</button>
                            </form>
                            @endif

                            @if(Auth::user()->role === 'pasien' && in_array($reservasi->status, ['menunggu', 'dikonfirmasi']))
                            <form method="POST" action="{{ route('reservasi.cancel', $reservasi->id) }}"
                                onsubmit="return confirm('Batalkan reservasi ini?')" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">Batalkan</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada reservasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $reservasis->links() }}</div>
</div>
@endsection