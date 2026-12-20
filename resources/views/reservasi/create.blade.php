@extends('layouts.app')

@section('title', 'Buat Reservasi')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Buat Reservasi</h1>

    <form method="POST" action="{{ route('reservasi.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        {{-- Pilih Jadwal --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Jadwal Dokter</label>

            <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                @forelse($jadwals as $jadwal)
                <label class="flex items-center justify-between gap-3 border rounded-xl px-4 py-3 cursor-pointer hover:border-teal-400 has-[:checked]:border-teal-500 has-[:checked]:bg-teal-50 transition">
                    <input type="radio" name="jadwal_dokter_id" value="{{ $jadwal->id }}"
                        class="text-teal-600 focus:ring-teal-500"
                        {{ old('jadwal_dokter_id') == $jadwal->id ? 'checked' : '' }}>

                    <div class="flex-1">
                        <div class="font-medium text-gray-800 text-sm">
                            {{ $jadwal->dokter->nama_dokter ?? '-' }}
                            @if($jadwal->dokter?->poli)
                            <span class="text-gray-400">({{ $jadwal->dokter->poli->nama_poli }})</span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $jadwal->tanggal->format('d M Y') }}
                            • {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                        </div>
                    </div>

                    <span class="text-xs px-2 py-0.5 rounded-full bg-teal-100 text-teal-700">
                        sisa {{ $jadwal->sisaKuota() }}
                    </span>
                </label>
                @empty
                <p class="text-gray-400 text-sm">Belum ada jadwal tersedia.</p>
                @endforelse
            </div>

            @error('jadwal_dokter_id')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Surat Rujukan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Surat Rujukan <span class="text-gray-400">(opsional, PDF/JPG, maks 2MB)</span>
            </label>
            <input type="file" name="surat_rujukan" accept=".pdf,.jpg,.jpeg"
                class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
            @error('surat_rujukan')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Catatan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Catatan <span class="text-gray-400">(opsional)</span>
            </label>
            <textarea name="catatan" rows="3"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">{{ old('catatan') }}</textarea>
            @error('catatan')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition">
                Simpan Reservasi
            </button>
            <a href="{{ route('reservasi.index') }}"
                class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection