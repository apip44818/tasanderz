@extends('layouts.app')

@section('content')

    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-teal-600 text-black text-center rounded-top-4">
                        <h3 class="mb-0">Pesan Layanan Kami</h3>
                    </div>
                    <div class="card-body p-4">
                        {{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- SweetAlert Success --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

{{-- SweetAlert Error Validasi --}}
@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        html: `
            <ul style="text-align:left;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        `,
    });
</script>
@endif

<form action="{{ route('pendaftaran.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Lengkap</label>
        <input type="text"
               name="nama_lengkap"
               value="{{ old('nama_lengkap') }}"
               class="form-control rounded-3 shadow-sm"
               placeholder="Masukkan nama lengkap Anda"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Nomor WhatsApp</label>
       <input type="text"
       name="nomor_whatsapp"
       value="{{ old('nomor_whatsapp') }}"
       class="form-control rounded-3 shadow-sm"
       placeholder="+6281234567890"
       required
       pattern="^\+?[0-9]+$"
       title="Nomor WhatsApp hanya boleh angka"
       oninput="this.value=this.value.replace(/[^0-9+]/g,'');">
       <small class="form-text text-muted">Sertakan kode negara (misalnya, +62).</small>
    </div>

    <div class="mb-3">
        <label for="jenis_kegiatan" class="form-label fw-semibold">Jenis Kegiatan</label>
        <select name="jenis_kegiatan" class="form-select" required>
            <option value="">-- Pilih Kegiatan --</option>
            @foreach ($kegiatan as $item)
                <option value="{{ $item->id }}" {{ old('jenis_kegiatan') == $item->id ? 'selected' : '' }}>
                    {{ $item->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Deskripsi Kegiatan</label>
        <textarea name="deskripsi"
                  class="form-control rounded-3 shadow-sm"
                  rows="4"
                  placeholder="Tuliskan detail acara Anda, misalnya:
- Jenis acara (pernikahan, ulang tahun, seminar, konser, dll.)
- Tanggal & lokasi acara
- Jumlah tamu yang diundang
- Kebutuhan khusus (MC, sound system, lighting, dekorasi, dll.)"
                  required>{{ old('deskripsi') }}</textarea>
        <small class="form-text text-muted">Min 10 karakter, Maks 500 karakter.</small>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-success rounded-pill py-2 fw-bold">
            Kirim Permintaan Pemesanan
        </button>
    </div>
</form>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
