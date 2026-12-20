<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $polis = Poli::when($search, function ($query) use ($search) {
            $query->where('nama_poli', 'like', "%{$search}%");
        })->paginate(10);

        return view('admin.poli.index', compact('polis', 'search'));
    }

    public function create()
    {
        return view('admin.poli.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:100|unique:poli,nama_poli',
            'deskripsi' => 'nullable|string',
        ]);

        Poli::create($validated);

        return redirect()->route('poli.index')
            ->with('success', 'Poli berhasil ditambahkan.');
    }

    public function show(Poli $poli)
    {
        return view('admin.poli.show', compact('poli'));
    }

    public function edit(Poli $poli)
    {
        return view('admin.poli.edit', compact('poli'));
    }

    public function update(Request $request, Poli $poli)
    {
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:100|unique:poli,nama_poli,' . $poli->id,
            'deskripsi' => 'nullable|string',
        ]);

        $poli->update($validated);

        return redirect()->route('poli.index')
            ->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli)
    {
        $poli->delete();

        return redirect()->route('poli.index')
            ->with('success', 'Poli berhasil dihapus.');
    }
}
