@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Edit Dokumentasi</h1>

    <form action="{{ route('documentation.update', $documentation->id) }}" method="POST" enctype="multipart/form-data" id="updateForm">
        @csrf
        @method('PUT')

        <!-- Foto Dokumentasi -->
        <div class="form-group">
            <label for="images">Foto Dokumentasi</label>

            <!-- Foto yang sudah ada -->
            <div class="mb-3 d-flex flex-wrap gap-2">
                @foreach($documentation->images as $img)
                    <div class="position-relative m-1" style="display:inline-block;">
                        <img src="{{ asset('images/' . $img->path_foto) }}"
                             alt="Foto"
                             class="img-thumbnail"
                             style="width: 120px; height: 120px; object-fit: cover;">

                        <!-- Tombol Hapus -->
                        <button type="button"
                                class="btn btn-danger btn-sm px-2 py-0"
                                style="position:absolute; top:0; right:0;"
                                onclick="deleteImage({{ $img->id }})">×</button>
                    </div>
                @endforeach
            </div>

            <!-- Input untuk menambah foto baru -->
            <input type="file" name="images[]" id="images" class="form-control mb-2" multiple>
            <small class="form-text text-muted">Kosongkan jika tidak ingin menambah foto baru.</small>
        </div>

        <!-- Deskripsi -->
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" required>{{ old('deskripsi', $documentation->deskripsi) }}</textarea>
        </div>

        <!-- Tahun -->
        <div class="form-group">
            <label for="tahun">Tahun</label>
            <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun', $documentation->tahun) }}" required>
        </div>

        <!-- Pilih Kegiatan -->
        <div class="form-group">
            <label for="id_kegiatan">Pilih Kegiatan</label>
            <select name="id_kegiatan" id="id_kegiatan" class="form-control" required>
                <option value="">Pilih Kegiatan</option>
                @foreach($kegiatans as $kegiatan)
                    <option value="{{ $kegiatan->id }}"
                        {{ $documentation->id_kegiatan == $kegiatan->id ? 'selected' : '' }}>
                        {{ $kegiatan->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tombol Update -->
        <button type="submit" class="btn btn-primary">Update Dokumentasi</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function deleteImage(imageId) {
        if (!confirm('Yakin ingin menghapus foto ini?')) return;

        fetch(`/documentation/image/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Berhasil Menghapus foto!');
            }
        }).catch(err => console.error(err));
    }
</script>
@endsection
