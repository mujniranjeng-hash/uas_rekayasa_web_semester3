<?php
// app/Models/Dokter.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $table = 'dokter';

    protected $fillable = ['poli_id', 'nama_dokter', 'spesialisasi', 'no_telp'];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }

    public function jadwalDokters(): HasMany
    {
        return $this->hasMany(JadwalDokter::class, 'dokter_id');
    }

    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'dokter_id');
    }
}
