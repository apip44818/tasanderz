<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrasiController extends Controller
{
    public function index()
    {
        $data = Registration::all();
        return view('pages.backend.registrasi.index', compact('data'));
    }

    public function create()
    {
        return view('pages.backend.registrasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_wa' => 'required',
            'jenis_kegiatan' => 'required',
            'tgl_pengajuan' => 'required|date',
            'status' => 'required',
        ]);

        Registration::create($request->all());

        return redirect()->route('registrasi.index')->with('success', 'Data berhasil disimpan.');
    }
}
