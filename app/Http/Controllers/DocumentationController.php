<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use App\Models\Kegiatan;
use App\Models\DocumentationImage;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class DocumentationController extends Controller
{
    public function index()
    {
        $documentations = Documentation::with(['kegiatan', 'images'])->get();
        return view('pages.backend.documentation.index', compact('documentations'));
    }

    public function create()
    {
        $kegiatans = Kegiatan::all();
        return view('pages.backend.documentation.create', compact('kegiatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'deskripsi' => 'required|string|max:255',
            'id_kegiatan' => 'required|exists:kegiatan,id',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $documentation = Documentation::create([
            'tahun' => $request->tahun,
            'deskripsi' => $request->deskripsi,
            'id_kegiatan' => $request->id_kegiatan,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->extension();

                $destinationPath = public_path('images/documentations');
                $img = Image::read($image->path());
                $img->resize(800, 800, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($destinationPath . '/' . $imageName);

                $documentation->images()->create([
                    'path_foto' => 'documentations/' . $imageName
                ]);
            }
        }

        return redirect()->route('documentation.index')->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $documentation = Documentation::with('images')->findOrFail($id);
        $kegiatans = Kegiatan::all();
        return view('pages.backend.documentation.edit', compact('documentation', 'kegiatans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'deskripsi' => 'required|string|max:255',
            'id_kegiatan' => 'required|exists:kegiatan,id',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $documentation = Documentation::findOrFail($id);
        $documentation->update([
            'tahun' => $request->tahun,
            'deskripsi' => $request->deskripsi,
            'id_kegiatan' => $request->id_kegiatan,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/documentations'), $fileName);

                $documentation->images()->create([
                    'path_foto' => 'documentations/' . $fileName
                ]);
            }
        }

        return redirect()->route('documentation.index')->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $documentation = Documentation::with('images')->findOrFail($id);

        foreach ($documentation->images as $img) {
            if (file_exists(public_path('images/' . $img->path_foto))) {
                unlink(public_path('images/' . $img->path_foto));
            }
            $img->delete();
        }

        $documentation->delete();

        return redirect()->route('documentation.index')->with('success', 'Dokumentasi berhasil dihapus');
    }

    public function destroyImage($id)
    {
        $image = DocumentationImage::findOrFail($id);
        $imagePath = public_path('images/' . $image->path_foto);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    public function galeri(Request $request)
    {
        $query = Documentation::with(['images', 'kegiatan']);

        if ($request->filled('kegiatan_id')) {
            $query->where('id_kegiatan', $request->kegiatan_id);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $documentations = $query->latest()->get();
        $list_kegiatan = Kegiatan::all();
        $list_tahun = Documentation::select('tahun')->distinct()->pluck('tahun');

        return view('includes.frontend.galeri', compact('documentations', 'list_kegiatan', 'list_tahun'));
    }
}
