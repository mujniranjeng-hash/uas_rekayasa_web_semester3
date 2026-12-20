@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Tambah Jadwal</h1>

    <form method="POST" action="{{ route('jadwal.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Dokter</label>
            <select name="dokter_id" class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
                <option value="">-- Pilih Dokter --</option>
                @foreach($dokters as $dokter)
                <option value="{{ $dokter->id }}" {{ old('dokter_id') == $dokter->id ? 'selected' : '' }}>
                    {{ $dokter->nama_dokter }} ({{ $dokter->poli->nama_poli ?? '-' }})
                </option>
                @endforeach
            </select>
            @error('dokter_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
            @error('tanggal') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}"
                    class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
                @error('jam_mulai') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}"
                    class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
                @error('jam_selesai') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kuota</label>
            <input type="number" name="kuota" value="{{ old('kuota', 10) }}" min="1"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
            @error('kuota') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition">Simpan</button>
            <a href="{{ route('jadwal.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Batal</a>
        </div>
    </form>
</div>
@endsection