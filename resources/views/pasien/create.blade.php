@extends('layouts.app')

@section('title', 'Buat Reservasi')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Buat Reservasi</h1>

    <form method="POST" action="{{ route('reservasi.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Jadwal Dokter</label>
            <select name="jadwal_dokter_id"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
                <option value="">-- Pilih Jadwal --</option>
                @foreach($jadwals as $jadwal)
                <option value="{{ $jadwal->id }}" {{ old('jadwal_dokter_id') == $jadwal->id ? 'selected' : '' }}>
                    {{ $jadwal->dokter->nama_dokter ?? '-' }} —
                    {{ $jadwal->tanggal }} ({{ $jadwal->jam_mulai }}–{{ $jadwal->jam_selesai }})
                    • sisa {{ max(0, $jadwal->kuota - $jadwal->terisi) }}
                </option>
                @endforeach
            </select>
            @error('jadwal_dokter_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Surat Rujukan (opsional, PDF/JPG maks 2MB)</label>
            <input type="file" name="surat_rujukan"
                class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
            @error('surat_rujukan') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
            <textarea name="catatan" rows="2"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">{{ old('catatan') }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition">
                Simpan Reservasi
            </button>
            <a href="{{ route('pasien.dashboard') }}"
                class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection