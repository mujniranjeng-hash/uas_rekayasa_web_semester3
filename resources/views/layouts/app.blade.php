<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KlinikQ')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100">

    @auth
    <div class="min-h-screen flex">

        {{-- SIDEBAR KIRI --}}
        <aside class="w-64 bg-gradient-to-b from-teal-700 to-cyan-800 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="h-16 flex items-center px-6 border-b border-white/10">
                <a href="{{ url('/') }}" class="text-2xl font-bold tracking-wide">KlinikQ</a>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>📊</span> Dashboard
                </a>
                <a href="{{ route('poli.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('poli.*') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>🏥</span> Poli
                </a>
                <a href="{{ route('dokter.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dokter.*') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>👨‍⚕️</span> Dokter
                </a>
                <a href="{{ route('jadwal.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('jadwal.*') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>📅</span> Jadwal
                </a>
                <a href="{{ route('reservasi.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('reservasi.*') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>📋</span> Reservasi
                </a>
                @else
                <a href="{{ route('pasien.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('pasien.dashboard') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>📊</span> Dashboard
                </a>
                <a href="{{ route('reservasi.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('reservasi.index') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>📋</span> Reservasi Saya
                </a>
                <a href="{{ route('reservasi.create') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('reservasi.create') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>➕</span> Buat Reservasi
                </a>
                <a href="{{ route('surat-rujukan.create') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('surat-rujukan.*') ? 'bg-white/20 text-white' : 'text-teal-100 hover:bg-white/10' }}">
                    <span>📄</span> Buat Surat Rujukan
                </a>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="text-xs text-teal-200 mb-2">{{ auth()->user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- KONTEN KANAN --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- TOPBAR berwarna --}}
            <header class="h-16 bg-gradient-to-r from-teal-500 via-cyan-500 to-blue-500 shadow-md flex items-center justify-between px-6 text-white">
                <h1 class="text-lg font-semibold">@yield('title', 'KlinikQ')</h1>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-white/90">{{ auth()->user()->name }}</span>
                    <div class="w-9 h-9 rounded-full bg-white text-teal-600 flex items-center justify-center font-bold shadow">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            {{-- BACKGROUND KONTEN BERWARNA --}}
            <main class="flex-1 p-6 bg-gradient-to-br from-teal-50 via-cyan-50 to-blue-50">
                @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg shadow-sm">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg shadow-sm">
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @else
    <main class="p-6 bg-gradient-to-br from-teal-50 via-cyan-50 to-blue-50 min-h-screen">
        @yield('content')
    </main>
    @endauth

</body>

</html>