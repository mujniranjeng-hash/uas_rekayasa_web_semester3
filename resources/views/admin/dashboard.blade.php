@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Admin</h2>
        <p class="text-sm text-gray-500">Ringkasan data reservasi poliklinik.</p>
    </div>

    {{-- Statistik berwarna --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-2xl shadow-md p-6 bg-gradient-to-br from-blue-500 to-indigo-600 text-white">
            <p class="text-sm text-blue-100">Total Reservasi</p>
            <p class="text-3xl font-bold mt-1">{{ $totalReservasi }}</p>
        </div>
        <div class="rounded-2xl shadow-md p-6 bg-gradient-to-br from-amber-400 to-orange-500 text-white">
            <p class="text-sm text-amber-100">Menunggu</p>
            <p class="text-3xl font-bold mt-1">{{ $menunggu }}</p>
        </div>
        <div class="rounded-2xl shadow-md p-6 bg-gradient-to-br from-emerald-400 to-teal-600 text-white">
            <p class="text-sm text-emerald-100">Dikonfirmasi</p>
            <p class="text-3xl font-bold mt-1">{{ $dikonfirmasi }}</p>
        </div>
    </div>

    {{-- Reservasi terbaru --}}
    <div class="bg-white rounded-2xl shadow-md p-6 border border-teal-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Reservasi Terbaru (via API)</h3>
        <div id="reservasi-terbaru" class="space-y-2 text-sm text-gray-700">
            <p class="text-gray-400">Memuat data...</p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', async function() {
        const container = document.getElementById('reservasi-terbaru');

        try {
            const response = await fetch('/api/v1/reservasi', {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer {{ $token }}'
                }
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const result = await response.json();
            const data = result.data || [];

            if (data.length === 0) {
                container.innerHTML = '<p class="text-gray-400">Belum ada reservasi.</p>';
                return;
            }

            container.innerHTML = data.map(r => `
                <div class="flex items-center justify-between border-b py-2">
                    <div>
                        <span class="font-semibold">#${r.id}</span>
                        <span class="ml-2">${r.pasien?.nama_lengkap ?? '-'}</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs bg-teal-100 text-teal-700">${r.status}</span>
                </div>
            `).join('');
        } catch (e) {
            container.innerHTML = '<p class="text-red-600">Error: Gagal memuat data (' + e.message + ')</p>';
        }
    });
</script>
@endsection