<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    // ===== FRONTEND =====
    public function index()
    {
        $kegiatan = Kegiatan::all();
        return view('includes.frontend.pendaftaran', compact('kegiatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_whatsapp' => 'required|string|max:20',
            'jenis_kegiatan' => 'required|exists:kegiatan,id',
            'deskripsi' => 'required|string|min:10|max:500',
        ]);

        Pendaftaran::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_whatsapp' => $request->nomor_whatsapp,
            'kegiatan_id' => $request->jenis_kegiatan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Permintaan pemesanan berhasil dikirim.');
    }

    // ===== BACKEND (ADMIN) =====
    public function adminIndex()
    {
        $pendaftarans = Pendaftaran::with('kegiatan')->latest()->get();
        return view('pages.backend.pendaftaran.index', compact('pendaftarans'));
    }

    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->delete();

        return back()->with('success', 'Data pendaftaran berhasil dihapus.');
    }
    public function acc($id)
{
    $pendaftaran = Pendaftaran::findOrFail($id);
    $pendaftaran->update(['status' => 'acc']);

    return redirect()->back()->with('success', 'Pendaftaran telah di-ACC.');
}



}
