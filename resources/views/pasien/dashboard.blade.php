@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Pasien</h2>
        <p class="text-sm text-gray-500">Selamat datang, {{ auth()->user()->name }}.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-md p-6 border border-teal-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Reservasi Terbaru</h3>
            <a href="{{ route('reservasi.create') }}"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-4 py-2 rounded-xl shadow transition">
                <span>➕</span> Buat Reservasi
            </a>
        </div>

        @if($reservasis->isEmpty())
        <p class="text-gray-400 text-sm">Belum ada reservasi.</p>
        @else
        <div class="space-y-3">
            @foreach($reservasis as $r)
            <div class="flex items-center justify-between border-b py-2 text-sm">
                <div>
                    <span class="font-semibold text-gray-800">#{{ $r->id }}</span>
                    <span class="ml-2 text-gray-600">{{ $r->dokter->nama_dokter ?? '-' }}</span>
                    <span class="ml-2 text-gray-400">{{ $r->tanggal_reservasi }}</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs bg-teal-100 text-teal-700">{{ $r->status }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection