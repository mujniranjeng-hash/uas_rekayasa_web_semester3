<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReservasiApiController;
use App\Http\Controllers\Api\JadwalApiController;
use App\Http\Controllers\Api\AuthApiController;

Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/reservasi', [ReservasiApiController::class, 'index']);
    Route::get('/v1/reservasi/{id}', [ReservasiApiController::class, 'show']);
    Route::post('/v1/reservasi', [ReservasiApiController::class, 'store']);
    Route::put('/v1/reservasi/{id}', [ReservasiApiController::class, 'update']);
    Route::delete('/v1/reservasi/{id}', [ReservasiApiController::class, 'destroy']);
    Route::get('/v1/jadwal/{id}/cek-slot', [JadwalApiController::class, 'cekSlot']);
    // Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/reservasi', [ReservasiApiController::class, 'index']);
    // ... route lain
    // });
});
