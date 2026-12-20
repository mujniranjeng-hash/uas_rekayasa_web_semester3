<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SuratRujukanController extends Controller
{
    /**
     * Tampilkan form buat surat rujukan.
     */
    public function create(): View
    {
        $pasien = Auth::user()->pasien;

        return view('surat-rujukan.create', compact('pasien'));
    }

    /**
     * Tampilkan preview surat rujukan yang siap dicetak/disimpan sebagai PDF.
     */
    public function preview(Request $request): View
    {
        $data = $request->validate([
            'nama_pasien' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:20'],
            'poli_tujuan' => ['required', 'string', 'max:255'],
            'dokter_tujuan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        return view('surat-rujukan.preview', compact('data'));
    }
}
