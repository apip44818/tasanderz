@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Form Registrasi Pengguna</h2>

    {{-- Menampilkan Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('registrasi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="no_wa" class="form-label">No WhatsApp</label>
           <input type="text"
       name="no_wa"
       id="no_wa"
       value="{{ old('no_wa') }}"
       class="form-control"
       required
       pattern="[0-9]+"
       title="Nomor WhatsApp hanya boleh angka">

        </div>
        <div class="mb-3">
            <label for="jenis_kegiatan" class="form-label">Jenis Kegiatan</label>
            <input type="text" name="jenis_kegiatan" id="jenis_kegiatan" value="{{ old('jenis_kegiatan') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="tgl_pengajuan" class="form-label">Tanggal Pengajuan</label>
            <input type="date" name="tgl_pengajuan" id="tgl_pengajuan" value="{{ old('tgl_pengajuan') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="disetujui" {{ old('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ old('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
