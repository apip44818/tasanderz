@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Carousel</h1>

    <!-- Form Upload Gambar -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <strong>Upload Gambar Baru</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.carousel.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="image">Pilih Gambar</label>
                    <input type="file" name="image[]" class="form-control" multiple required>
                </div>
                    <button type="submit" class="btn btn-success mt-2">Upload</button>
            </form>
        </div>
    </div>

    <!-- List Gambar Carousel -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <strong>Gambar Carousel</strong>
        </div>
        <div class="card-body">
            @if($carousels->isNotEmpty())
                <div class="row">
                    @foreach($carousels as $carousel)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow">
                                <img src="{{ asset($carousel->image) }}" class="card-img-top" alt="Gambar Carousel" style="height: 150px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <form action="{{ route('admin.carousel.destroy', $carousel->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Belum ada gambar di carousel.</p>
            @endif
        </div>
    </div>
</div>
@endsection
