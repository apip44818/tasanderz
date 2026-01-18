<?php
namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::all();
        return view('pages.backend.kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('pages.backend.kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Kegiatan::create($request->all());

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }
    public function edit($id)
{
    $kegiatan = Kegiatan::findOrFail($id);
    return view('pages.backend.kegiatan.edit', compact('kegiatan'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'deskripsi' => 'required|string',
    ]);

    $kegiatan = Kegiatan::findOrFail($id);
    $kegiatan->update($request->all());

    return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil diperbarui.');
}
public function destroy($id)
{
    $kegiatan = Kegiatan::findOrFail($id);
    $kegiatan->delete();

    return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil dihapus.');
}
}
