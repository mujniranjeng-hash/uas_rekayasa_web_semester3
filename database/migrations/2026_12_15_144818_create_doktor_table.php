<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poli_id')->constrained('poli')->cascadeOnDelete();
            $table->string('nama_dokter', 100);
            $table->string('spesialisasi', 100)->nullable();
            $table->string('no_telp', 20)->nullable();
            $table->timestamps();

            $table->index('poli_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokter');
    }
};
