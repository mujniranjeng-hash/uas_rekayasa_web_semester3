@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Detail Reservasi #{{ $reservasi->id }}</h1>

    <dl class="space-y-2 text-sm">
        <div class="flex">
            <dt class="w-36 text-gray-500">Pasien</dt>
            <dd class="font-medium text-gray-800">{{ $reservasi->pasien->nama_lengkap ?? '-' }}</dd>
        </div>
        <div class="flex">
            <dt class="w-36 text-gray-500">Dokter</dt>
            <dd class="font-medium text-gray-800">{{ $reservasi->dokter->nama_dokter ?? '-' }}</dd>
        </div>
        <div class="flex">
            <dt class="w-36 text-gray-500">Tanggal</dt>
            <dd class="font-medium text-gray-800">{{ $reservasi->tanggal_reservasi }}</dd>
        </div>
        <div class="flex">
            <dt class="w-36 text-gray-500">Status</dt>
            <dd><span class="px-2 py-0.5 rounded-full text-xs bg-teal-100 text-teal-700">{{ ucfirst($reservasi->status) }}</span></dd>
        </div>
        <div class="flex">
            <dt class="w-36 text-gray-500">Catatan</dt>
            <dd class="font-medium text-gray-800">{{ $reservasi->catatan ?? '-' }}</dd>
        </div>
        <div class="flex">
            <dt class="w-36 text-gray-500">Surat Rujukan</dt>
            <dd>
                @if($reservasi->surat_rujukan)
                <a href="{{ route('reservasi.download-surat', $reservasi->id) }}" class="text-teal-600 hover:underline font-medium">Download surat</a>
                @else
                <span class="text-gray-400">Tidak ada</span>
                @endif
            </dd>
        </div>
    </dl>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('reservasi.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('reservasi.edit', $reservasi->id) }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 text-white font-semibold shadow transition">Edit Status</a>
        @endif
    </div>
</div>
@endsection