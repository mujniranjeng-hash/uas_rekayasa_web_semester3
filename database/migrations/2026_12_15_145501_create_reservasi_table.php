<?php
// database/migrations/2025_01_01_000005_create_reservasi_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('jadwal_dokter_id')->constrained('jadwal_dokter')->cascadeOnDelete();
            $table->foreignId('dokter_id')->constrained('dokter')->cascadeOnDelete();
            $table->date('tanggal_reservasi');
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'batal'])
                ->default('menunggu');
            $table->string('surat_rujukan', 255)->nullable(); // path file
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Satu pasien tidak boleh reservasi di slot yang sama
            $table->unique(['pasien_id', 'jadwal_dokter_id'], 'unique_pasien_jadwal');
            $table->index(['status', 'tanggal_reservasi']);
            $table->index('jadwal_dokter_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
