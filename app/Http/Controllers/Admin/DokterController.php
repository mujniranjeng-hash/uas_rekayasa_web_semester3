<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokter::with('poli');

        if ($request->filled('search')) {
            $query->where('nama_dokter', 'like', '%' . $request->search . '%');
        }

        $dokters = $query->latest()->paginate(10)->withQueryString();

        return view('dokter.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::orderBy('nama_poli')->get();
        return view('dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'poli_id' => 'required|exists:poli,id',
            'nama_dokter' => 'required|string|max:255',
        ]);

        Dokter::create($request->only('poli_id', 'nama_dokter'));

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function show(Dokter $dokter)
    {
        $dokter->load('poli');
        return view('dokter.show', compact('dokter'));
    }

    public function edit(Dokter $dokter)
    {
        $polis = Poli::orderBy('nama_poli')->get();
        return view('dokter.edit', compact('dokter', 'polis'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $request->validate([
            'poli_id' => 'required|exists:poli,id',
            'nama_dokter' => 'required|string|max:255',
        ]);

        $dokter->update($request->only('poli_id', 'nama_dokter'));

        return redirect()->route('dokter.index')->with('success', 'Data dokter diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokter.index')->with('success', 'Dokter dihapus.');
    }
}
