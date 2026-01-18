<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimoni;

class TestimoniController extends Controller
{
    // Menampilkan testimoni di halaman publik (hanya yang sudah di-approve)
    public function index()
    {
        // $testimonis = Testimoni::where('status', 'approved')->latest()->get();
        // return view('includes.frontend.testimoni', compact('testimonis'));
        $testimonis = Testimoni::where('status', 'approved')->latest()->get();
        return view('pages.frontend.testimoni', compact('testimonis'));
    }

    // Simpan testimoni dari user (dengan status pending)
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'profesi' => 'required',
            'pesan' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testimoni::create([
            'nama' => $request->nama,
            'profesi' => $request->profesi,
            'pesan' => $request->pesan,
            'rating' => $request->rating,
            'status' => 'pending',
        ]);

        return redirect()->route('testimoni')->with('success', 'Testimoni berhasil dikirim!');
    }

    // Admin meng-ACC testimoni
    public function approve($id)
    {
        $testimoni = Testimoni::findOrFail($id);
        $testimoni->status = 'approved';
        $testimoni->save();

        return redirect()->back()->with('success', 'Testimoni berhasil di-ACC');
    }

    // Admin melihat semua testimoni
    public function adminIndex()
    {
        $testimonis = Testimoni::latest()->get();
        return view('pages.backend.testimoni.index', compact('testimonis'));
    }
    public function destroy($id)
    {
        $testimoni = Testimoni::findOrFail($id);
        $testimoni->delete();

        return redirect()->back()->with('success', 'Testimoni berhasil dihapus!');
    }



}
