<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReservasiController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        if ($user->role === 'admin') {
            $reservasis = Reservasi::with(['pasien', 'dokter', 'jadwalDokter'])
                ->when($search, function ($query) use ($search) {
                    $query->whereHas('pasien', function ($q) use ($search) {
                        $q->where('nama_lengkap', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(10);
        } else {
            $pasien = $user->pasien;
            $reservasis = Reservasi::with(['dokter', 'jadwalDokter'])
                ->where('pasien_id', $pasien->id)
                ->latest()
                ->paginate(10);
        }

        return view('reservasi.index', compact('reservasis', 'search'));
    }

    public function create()
    {
        $jadwals = JadwalDokter::with('dokter.poli')
            ->where('tanggal', '>=', now()->toDateString())
            ->whereColumn('terisi', '<', 'kuota')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('reservasi.create', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $pasien = $user->pasien;

        if (!$pasien) {
            return redirect()->route('pasien.dashboard')
                ->with('error', 'Data pasien belum lengkap. Hubungi admin.');
        }

        $validated = $request->validate([
            'jadwal_dokter_id' => 'required|exists:jadwal_dokter,id',
            'surat_rujukan' => 'nullable|file|mimes:pdf,jpg,jpeg|max:2048',
            'catatan' => 'nullable|string|max:500',
        ]);

        $jadwal = JadwalDokter::findOrFail($validated['jadwal_dokter_id']);

        if ($jadwal->terisi >= $jadwal->kuota) {
            return back()->withInput()
                ->with('error', 'Kuota jadwal ini sudah penuh.');
        }

        $exists = Reservasi::where('pasien_id', $pasien->id)
            ->where('jadwal_dokter_id', $jadwal->id)
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'Anda sudah memiliki reservasi aktif di jadwal ini.');
        }

        $suratPath = null;
        if ($request->hasFile('surat_rujukan')) {
            $suratPath = $request->file('surat_rujukan')
                ->store('surat_rujukan', 'private');
        }

        Reservasi::create([
            'pasien_id' => $pasien->id,
            'jadwal_dokter_id' => $jadwal->id,
            'dokter_id' => $jadwal->dokter_id,
            'tanggal_reservasi' => $jadwal->tanggal,
            'status' => 'menunggu',
            'surat_rujukan' => $suratPath,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $jadwal->increment('terisi');

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dibuat. Menunggu konfirmasi admin.');
    }

    public function show(Reservasi $reservasi)
    {
        $this->authorize('view-reservasi', $reservasi);

        return view('reservasi.show', compact('reservasi'));
    }

    public function edit(Reservasi $reservasi)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('reservasi.edit', compact('reservasi'));
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,selesai,batal',
            'catatan' => 'nullable|string|max:500',
        ]);

        $oldStatus = $reservasi->status;
        $reservasi->update($validated);

        if ($oldStatus !== 'batal' && $validated['status'] === 'batal') {
            $reservasi->jadwalDokter->decrement('terisi');
        }

        if ($oldStatus === 'batal' && $validated['status'] !== 'batal') {
            $jadwal = $reservasi->jadwalDokter;
            if ($jadwal->terisi >= $jadwal->kuota) {
                return back()->with('error', 'Kuota sudah penuh, tidak bisa mengaktifkan kembali.');
            }
            $jadwal->increment('terisi');
        }

        return redirect()->route('reservasi.index')
            ->with('success', 'Status reservasi diperbarui.');
    }

    public function destroy(Reservasi $reservasi)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($reservasi->surat_rujukan) {
            Storage::disk('private')->delete($reservasi->surat_rujukan);
        }

        if (in_array($reservasi->status, ['menunggu', 'dikonfirmasi'])) {
            $reservasi->jadwalDokter->decrement('terisi');
        }

        $reservasi->delete();

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dihapus.');
    }

    public function downloadSurat(Reservasi $reservasi)
    {
        $user = Auth::user();

        if ($user->role !== 'admin' && $reservasi->pasien->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengunduh file ini.');
        }

        if (!$reservasi->surat_rujukan || !Storage::disk('private')->exists($reservasi->surat_rujukan)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('private')->download($reservasi->surat_rujukan);
    }

    public function cancel(Reservasi $reservasi)
    {
        $this->authorize('cancel-reservasi', $reservasi);

        $reservasi->update(['status' => 'batal']);
        $reservasi->jadwalDokter->decrement('terisi');

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
