@extends('layouts.app')

@section('title', 'Detail Poli')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-4">Detail Poli</h1>
    <dl class="space-y-2">
        <div>
            <dt class="text-sm text-gray-500">ID</dt>
            <dd class="font-medium">{{ $poli->id }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Nama Poli</dt>
            <dd class="font-medium">{{ $poli->nama_poli }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Deskripsi</dt>
            <dd class="font-medium">{{ $poli->deskripsi ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Dibuat</dt>
            <dd class="font-medium">{{ $poli->created_at->format('d/m/Y H:i') }}</dd>
        </div>
    </dl>
    <a href="{{ route('poli.index') }}" class="mt-4 inline-block text-blue-600">← Kembali</a>
</div>
@endsection