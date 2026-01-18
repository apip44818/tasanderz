@extends('layouts.app')

@section('content')
<section id="galeri" class="gallery pt-10 mt-5">
  <div class="container">

    <style>
      .gallery-img-wrapper {
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        border-radius: 8px;
      }

      .gallery-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
      }

      .gallery-img-wrapper img:hover {
        transform: scale(1.05);
      }
    </style>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('galeri.index') }}" class="row g-2 mb-4 justify-content-center">
      <div class="col-md-5">
        <select name="kegiatan_id" class="form-select">
          <option value="">-- Pilih Kegiatan --</option>
          @foreach ($list_kegiatan as $kegiatan)
            <option value="{{ $kegiatan->id }}" {{ request('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>
              {{ $kegiatan->nama }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <select name="tahun" class="form-select">
          <option value="">-- Pilih Tahun --</option>
          @foreach ($list_tahun as $tahun)
            <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
              {{ $tahun }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-primary w-100" type="submit">Filter</button>
      </div>
    </form>
    <!-- End Filter Form -->

    <!-- Heading -->
    <div class="text-center mb-5">
      <h2 class="fw-bold">Galeri Dokumentasi Acara</h2>
      <p class="text-muted">
        Kami telah menangani berbagai acara yang mengesankan.<br>
        Berikut dokumentasi foto-foto terbaik dari momen-momen spesial tersebut.
      </p>
    </div>
    <!-- End Heading -->

    <!-- Gallery Cards -->
    <div class="row g-4">
      @forelse($documentations as $doc)
        <div class="col-12 col-sm-6 col-md-4">
          <div class="card h-100 shadow-sm">
            @if($doc->images->count() > 0)
              <a href="{{ asset('images/' . $doc->images->first()->path_foto) }}"
                 class="glightbox"
                 data-gallery="galeri-{{ $doc->id }}"
                 data-title="{{ $doc->kegiatan->nama ?? 'Dokumentasi Acara' }}"
                 data-description="{{ $doc->deskripsi }}">
                <div class="gallery-img-wrapper">
                  <img src="{{ asset('images/' . $doc->images->first()->path_foto) }}"
                       alt="{{ $doc->kegiatan->nama ?? 'Foto Dokumentasi' }}">
                </div>
              </a>

              @foreach($doc->images->skip(1) as $img)
                <a href="{{ asset('images/' . $img->path_foto) }}"
                   class="glightbox d-none"
                   data-gallery="galeri-{{ $doc->id }}"
                   data-title="{{ $doc->kegiatan->nama ?? 'Dokumentasi Acara' }}"
                   data-description="{{ $doc->deskripsi }}">
                </a>
              @endforeach
            @endif

            <div class="card-body">
              <h5 class="card-title">
                {{ $doc->kegiatan->nama ?? 'Dokumentasi Acara' }} ({{ $doc->tahun }})
              </h5>
              <p class="card-text">{{ $doc->deskripsi }}</p>
            </div>
          </div>
        </div>
      @empty
        <p class="text-center">Belum ada dokumentasi acara yang diunggah.</p>
      @endforelse
    </div>
    <!-- End Gallery Cards -->

  </div>
</section>
@endsection
