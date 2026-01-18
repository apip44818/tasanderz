<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carousel;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::all();
        return view('pages.backend.carousel.index', compact('carousels'));
    }

    public function store(Request $request)
{
    $request->validate([
        'image.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
    ]);

    if ($request->hasFile('image')) {
        foreach ($request->file('image') as $file) {
            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/carousel'), $imageName);

            Carousel::create([
                'image' => 'uploads/carousel/' . $imageName,
                'is_active' => true
            ]);
        }
    }

    return redirect()->back()->with('success', 'Gambar carousel berhasil ditambahkan!');
}


    public function destroy($id)
{
    $carousel = Carousel::findOrFail($id);

    // Hapus file dari storage kalau perlu
    if (file_exists(public_path($carousel->image))) {
        unlink(public_path($carousel->image));
    }

    $carousel->delete();

    return redirect()->route('admin.carousel.index')->with('success', 'Gambar berhasil dihapus');
}

}
