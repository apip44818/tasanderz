@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Tambah Dokumentasi Baru</h1>

    <form action="{{ route('documentation.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Foto Dokumentasi -->
        <div class="form-group">
            <label for="fileInput">Foto Dokumentasi</label>
            <input type="file" id="fileInput" class="form-control mb-2" name="images[]" multiple>
            <small class="form-text text-muted">Anda dapat memilih banyak foto sekaligus, dan klik lagi untuk menambah foto baru.</small>

            <!-- Input tersembunyi untuk menyimpan semua file -->
            <div id="files-container"></div>

            <!-- Preview Container -->
            <div id="preview-images" class="mt-3 d-flex flex-wrap gap-2"></div>
        </div>

        <!-- Deskripsi -->
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" required>{{ old('deskripsi') }}</textarea>
        </div>

        <!-- Tahun -->
        <div class="form-group">
            <label for="tahun">Tahun</label>
            <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun') }}" required>
        </div>

        <!-- Pilih Kegiatan -->
        <div class="form-group">
            <label for="id_kegiatan">Pilih Kegiatan</label>
            <select name="id_kegiatan" id="id_kegiatan" class="form-control" required>
                <option value="">Pilih Kegiatan</option>
                @foreach($kegiatans as $kegiatan)
                    <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Tambah Dokumentasi</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    let filesArray = [];

    const fileInput = document.getElementById('fileInput');
    const previewContainer = document.getElementById('preview-images');
    const filesContainer = document.getElementById('files-container');

    fileInput.addEventListener('change', function(event) {
        Array.from(event.target.files).forEach(file => {
            if (file.type.startsWith('image/')) {
                filesArray.push(file);
            }
        });
        updatePreview();
        updateHiddenInputs();
        fileInput.value = ''; // Reset agar bisa memilih file baru
    });

    function updatePreview() {
        previewContainer.innerHTML = '';
        filesArray.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgWrapper = document.createElement('div');
                imgWrapper.className = 'position-relative m-1';
                imgWrapper.style.display = 'inline-block';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.width = '120px';
                img.style.height = '120px';
                img.style.objectFit = 'cover';
                imgWrapper.appendChild(img);

                // Tombol hapus
                const removeBtn = document.createElement('button');
                removeBtn.innerHTML = '×';
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-danger btn-sm';
                removeBtn.style.position = 'absolute';
                removeBtn.style.top = '0';
                removeBtn.style.right = '0';
                removeBtn.addEventListener('click', () => {
                    filesArray.splice(index, 1);
                    updatePreview();
                    updateHiddenInputs();
                });
                imgWrapper.appendChild(removeBtn);

                previewContainer.appendChild(imgWrapper);
            };
            reader.readAsDataURL(file);
        });
    }

    function updateHiddenInputs() {
        filesContainer.innerHTML = '';
        const dataTransfer = new DataTransfer();
        filesArray.forEach(file => dataTransfer.items.add(file));
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'file';
        hiddenInput.name = 'images[]';
        hiddenInput.files = dataTransfer.files;
        hiddenInput.className = 'd-none';
        filesContainer.appendChild(hiddenInput);
    }
</script>
@endsection
