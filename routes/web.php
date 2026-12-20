<?php

use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\SuratRujukanController;
use Illuminate\Support\Facades\Route;

// Root: arahkan sesuai status login dan role
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect('/admin/dashboard')
            : redirect('/pasien/dashboard');
    }
    return redirect('/login');
});

// Dashboard admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $totalReservasi = \App\Models\Reservasi::count();
        $menunggu = \App\Models\Reservasi::where('status', 'menunggu')->count();
        $dikonfirmasi = \App\Models\Reservasi::where('status', 'dikonfirmasi')->count();

        // Buat token sementara agar dashboard bisa fetch API via JS
        $token = auth()->user()->createToken('dashboard-admin')->plainTextToken;

        return view('admin.dashboard', compact('totalReservasi', 'menunggu', 'dikonfirmasi', 'token'));
    })->name('admin.dashboard');

    Route::resource('poli', PoliController::class);
    Route::resource('dokter', \App\Http\Controllers\Admin\DokterController::class);
    Route::resource('jadwal', \App\Http\Controllers\Admin\JadwalController::class);
});

// Dashboard pasien + Surat Rujukan (khusus pasien)
Route::middleware(['auth', 'role:pasien'])->group(function () {
    Route::get('/pasien/dashboard', function () {
        $pasien = auth()->user()->pasien;
        $reservasis = $pasien ? $pasien->reservasis()->latest()->take(5)->get() : collect();

        $token = auth()->user()->createToken('dashboard-pasien')->plainTextToken;

        return view('pasien.dashboard', compact('reservasis', 'token'));
    })->name('pasien.dashboard');

    // Surat Rujukan
    Route::get('/surat-rujukan', [SuratRujukanController::class, 'create'])->name('surat-rujukan.create');
    Route::post('/surat-rujukan', [SuratRujukanController::class, 'preview'])->name('surat-rujukan.preview');
});

// Reservasi (admin & pasien)
Route::middleware('auth')->group(function () {
    Route::resource('reservasi', ReservasiController::class);
    Route::get('reservasi/{reservasi}/download-surat', [ReservasiController::class, 'downloadSurat'])
        ->name('reservasi.download-surat');
    Route::patch('reservasi/{reservasi}/cancel', [ReservasiController::class, 'cancel'])
        ->name('reservasi.cancel');
});

require __DIR__ . '/auth.php';
