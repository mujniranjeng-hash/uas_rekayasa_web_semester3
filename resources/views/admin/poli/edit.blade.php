@extends('layouts.app')

@section('title', 'Edit Poli')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-4">Edit Poli</h1>

    <form action="{{ route('poli.update', $poli) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Poli</label>
            <input type="text" name="nama_poli" value="{{ old('nama_poli', $poli->nama_poli) }}"
                class="border rounded w-full px-3 py-2 @error('nama_poli') border-red-500 @enderror">
            @error('nama_poli') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="deskripsi" class="border rounded w-full px-3 py-2">{{ old('deskripsi', $poli->deskripsi) }}</textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('poli.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection