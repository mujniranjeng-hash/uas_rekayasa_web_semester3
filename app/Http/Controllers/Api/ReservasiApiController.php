<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\JadwalDokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservasi::with(['pasien', 'dokter', 'jadwalDokter']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar reservasi',
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        $reservasi = Reservasi::with(['pasien', 'dokter', 'jadwalDokter'])->find($id);

        if (! $reservasi) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail reservasi',
            'data' => $reservasi,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_dokter_id' => 'required|exists:jadwal_dokter,id',
        ]);

        $jadwal = JadwalDokter::find($request->jadwal_dokter_id);

        if ($jadwal->terisi >= $jadwal->kuota) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota jadwal sudah penuh',
            ], 422);
        }

        $pasien = Auth::user()->pasien;

        if (! $pasien) {
            return response()->json([
                'success' => false,
                'message' => 'Data pasien tidak ditemukan',
            ], 422);
        }

        $reservasi = Reservasi::create([
            'pasien_id' => $pasien->id,
            'jadwal_dokter_id' => $jadwal->id,
            'dokter_id' => $jadwal->dokter_id,
            'tanggal_reservasi' => $jadwal->tanggal,
            'status' => 'menunggu',
        ]);

        $jadwal->increment('terisi');

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dibuat',
            'data' => $reservasi,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $reservasi = Reservasi::find($id);

        if (! $reservasi) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,selesai,batal',
        ]);

        $reservasi->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status reservasi diperbarui',
            'data' => $reservasi,
        ]);
    }

    public function destroy($id)
    {
        $reservasi = Reservasi::find($id);

        if (! $reservasi) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi tidak ditemukan',
            ], 404);
        }

        $reservasi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dihapus',
        ]);
    }
}
