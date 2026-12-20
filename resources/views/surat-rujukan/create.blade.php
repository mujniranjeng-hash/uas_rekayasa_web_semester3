@extends('layouts.app')

@section('title', 'Buat Surat Rujukan')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-1">Buat Surat Rujukan</h1>
    <p class="text-sm text-gray-500 mb-6">Isi data di bawah, lalu cetak/simpan sebagai PDF untuk diunggah ke reservasi.</p>

    <form method="POST" action="{{ route('surat-rujukan.preview') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pasien</label>
            <input type="text" name="nama_pasien" value="{{ old('nama_pasien', auth()->user()->name) }}"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5" required>
            @error('nama_pasien') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
            <input type="text" name="nik" value="{{ old('nik', auth()->user()->pasien->nik ?? '') }}"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5" required>
            @error('nik') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Poli Tujuan</label>
                <input type="text" name="poli_tujuan" value="{{ old('poli_tujuan') }}" placeholder="Contoh: Poli Gigi"
                    class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5" required>
                @error('poli_tujuan') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dokter Tujuan</label>
                <input type="text" name="dokter_tujuan" value="{{ old('dokter_tujuan') }}" placeholder="Contoh: Dr. Remon"
                    class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5" required>
                @error('dokter_tujuan') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5" required>
            @error('tanggal') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan <span class="text-gray-400">(opsional)</span></label>
            <textarea name="catatan" rows="3"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">{{ old('catatan') }}</textarea>
            @error('catatan') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition">
                Buat & Lihat Surat
            </button>
            <a href="{{ route('pasien.dashboard') }}"
                class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Batal</a>
        </div>
    </form>
</div>
@endsection