<?php
// database/migrations/2025_01_01_000003_create_jadwal_dokter_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_dokter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dokter_id')->constrained('dokter')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('kuota')->default(10);
            $table->integer('terisi')->default(0);
            $table->timestamps();

            // Satu dokter tidak boleh punya jadwal sama di tanggal & jam yang sama
            $table->unique(['dokter_id', 'tanggal', 'jam_mulai'], 'unique_jadwal');
            $table->index(['tanggal', 'dokter_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_dokter');
    }
};
