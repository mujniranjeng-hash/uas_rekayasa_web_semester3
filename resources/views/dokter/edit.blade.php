@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit Dokter</h1>

    <form method="POST" action="{{ route('dokter.update', $dokter->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Poli</label>
            <select name="poli_id" class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
                @foreach($polis as $poli)
                <option value="{{ $poli->id }}" {{ old('poli_id', $dokter->poli_id) == $poli->id ? 'selected' : '' }}>
                    {{ $poli->nama_poli }}
                </option>
                @endforeach
            </select>
            @error('poli_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Dokter</label>
            <input type="text" name="nama_dokter" value="{{ old('nama_dokter', $dokter->nama_dokter) }}"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
            @error('nama_dokter') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition">
                Update
            </button>
            <a href="{{ route('dokter.index') }}"
                class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection