@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-100 p-4 rounded">
            <p class="text-sm text-gray-600">Total Reservasi</p>
            <p class="text-2xl font-bold">{{ $totalReservasi }}</p>
        </div>
        <div class="bg-yellow-100 p-4 rounded">
            <p class="text-sm text-gray-600">Menunggu</p>
            <p class="text-2xl font-bold">{{ $menunggu }}</p>
        </div>
        <div class="bg-green-100 p-4 rounded">
            <p class="text-sm text-gray-600">Dikonfirmasi</p>
            <p class="text-2xl font-bold">{{ $dikonfirmasi }}</p>
        </div>
    </div>

    <h2 class="text-lg font-semibold mb-2">Reservasi Terbaru (via API)</h2>
    <div id="reservasi-terbaru" class="mt-2"></div>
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
                container.innerHTML = '<p class="text-gray-500 text-sm">Belum ada reservasi.</p>';
                return;
            }

            container.innerHTML = data.map(r => `
                <div class="border-b py-2 text-sm">
                    <span class="font-medium">#${r.id}</span> –
                    ${r.pasien?.nama_lengkap ?? '-'} (${r.status})
                </div>
            `).join('');
        } catch (e) {
            container.innerHTML = '<p class="text-red-600 text-sm">Error: Gagal memuat data (' + e.message + ')</p>';
        }
    });
</script>
@endsection