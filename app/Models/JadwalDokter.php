<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalDokter extends Model
{
    protected $table = 'jadwal_dokter';

    protected $fillable = [
        'dokter_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'terisi',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jam_mulai' => 'string',
        'jam_selesai' => 'string',
    ];

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'jadwal_dokter_id');
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terisi);
    }
}
