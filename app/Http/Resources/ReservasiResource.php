<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservasiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pasien' => [
                'id' => $this->pasien->id,
                'nama_lengkap' => $this->pasien->nama_lengkap,
                'nik' => $this->pasien->nik,
            ],
            'dokter' => [
                'id' => $this->dokter->id,
                'nama_dokter' => $this->dokter->nama_dokter,
                'poli' => $this->dokter->poli->nama_poli,
            ],
            'tanggal_reservasi' => $this->tanggal_reservasi->format('Y-m-d'),
            'status' => $this->status,
            'catatan' => $this->catatan,
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
