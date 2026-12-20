<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JadwalDokter;

class JadwalApiController extends Controller
{
    public function cekSlot($id)
    {
        $jadwal = JadwalDokter::find($id);

        if (! $jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cek slot jadwal',
            'data' => [
                'jadwal_id' => $jadwal->id,
                'kuota' => $jadwal->kuota,
                'terisi' => $jadwal->terisi,
                'tersedia' => max(0, $jadwal->kuota - $jadwal->terisi),
                'status' => $jadwal->terisi >= $jadwal->kuota ? 'penuh' : 'tersedia',
            ],
        ]);
    }
}
