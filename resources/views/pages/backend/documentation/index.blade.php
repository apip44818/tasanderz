@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Daftar Dokumentasi</h1>

    <!-- Tombol untuk menambah dokumentasi baru -->
    <a href="{{ route('documentation.create') }}" class="btn btn-primary mb-3">Tambah Dokumentasi</a>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Deskripsi</th>
                            <th>Tahun</th>
                            <th>Kegiatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documentations as $documentation)
                            <tr>
                                <td>
                                    @if($documentation->images->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($documentation->images as $img)
                                                <img src="{{ asset('images/' . $img->path_foto) }}" alt="Foto" width="80" height="80" class="img-thumbnail" style="object-fit: cover;">
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td>{{ $documentation->deskripsi }}</td>
                                <td>{{ $documentation->tahun }}</td>
                                <td>{{ $documentation->kegiatan ? $documentation->kegiatan->nama : 'Tidak Ada' }}</td>
                                <td>
                                    <a href="{{ route('documentation.edit', $documentation->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('documentation.destroy', $documentation->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumentasi ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
