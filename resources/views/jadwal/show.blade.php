@extends('layouts.app')

@section('title', 'Detail Jadwal')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Detail Jadwal</h1>

    <dl class="space-y-2 text-sm">
        <div class="flex">
            <dt class="w-32 text-gray-500">ID</dt>
            <dd class="font-medium text-gray-800">{{ $jadwal->id }}</dd>
        </div>
        <div class="flex">
            <dt class="w-32 text-gray-500">Dokter</dt>
            <dd class="font-medium text-gray-800">{{ $jadwal->dokter->nama_dokter ?? '-' }}</dd>
        </div>
        <div class="flex">
            <dt class="w-32 text-gray-500">Tanggal</dt>
            <dd class="font-medium text-gray-800">{{ $jadwal->tanggal }}</dd>
        </div>
        <div class="flex">
            <dt class="w-32 text-gray-500">Jam</dt>
            <dd class="font-medium text-gray-800">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</dd>
        </div>
        <div class="flex">
            <dt class="w-32 text-gray-500">Kuota</dt>
            <dd class="font-medium text-gray-800">{{ $jadwal->kuota }}</dd>
        </div>
        <div class="flex">
            <dt class="w-32 text-gray-500">Terisi</dt>
            <dd class="font-medium text-gray-800">{{ $jadwal->terisi }}</dd>
        </div>
    </dl>

    <div class="mt-6">
        <a href="{{ route('jadwal.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
    </div>
</div>
@endsection