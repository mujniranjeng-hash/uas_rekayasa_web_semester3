@extends('layouts.app')

@section('title', 'Edit Status Reservasi')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-6 border border-teal-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit Status Reservasi #{{ $reservasi->id }}</h1>

    <form method="POST" action="{{ route('reservasi.update', $reservasi->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">
                @foreach(['menunggu','dikonfirmasi','selesai','batal'] as $status)
                <option value="{{ $status }}" {{ old('status', $reservasi->status) == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
                @endforeach
            </select>
            @error('status') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
            <textarea name="catatan" rows="3"
                class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 text-sm px-4 py-2.5">{{ old('catatan', $reservasi->catatan) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition">Update</button>
            <a href="{{ route('reservasi.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Batal</a>
        </div>
    </form>
</div>
@endsection