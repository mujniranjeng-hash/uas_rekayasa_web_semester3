<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = JadwalDokter::with('dokter')->latest()->paginate(10);
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $dokters = Dokter::with('poli')->get();
        return view('jadwal.create', compact('dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota' => 'required|integer|min:1',
        ]);

        JadwalDokter::create([
            'dokter_id' => $request->dokter_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota' => $request->kuota,
            'terisi' => 0,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(JadwalDokter $jadwal)
    {
        $jadwal->load('dokter');
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(JadwalDokter $jadwal)
    {
        $dokters = Dokter::with('poli')->get();
        return view('jadwal.edit', compact('jadwal', 'dokters'));
    }

    public function update(Request $request, JadwalDokter $jadwal)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota' => 'required|integer|min:1',
        ]);

        $jadwal->update($request->only('dokter_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'kuota'));

        return redirect()->route('jadwal.index')->with('success', 'Jadwal diperbarui.');
    }

    public function destroy(JadwalDokter $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal dihapus.');
    }
}
