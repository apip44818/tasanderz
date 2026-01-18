@extends('layouts.app')

@section('content')

<!-- Jika belum include di layout -->
<link rel="stylesheet" href="{{ asset('frontend/vendor/bootstrap/css/bootstrap.min.css') }}">
<script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<link href="{{ asset('frontend/css/main.css') }}" rel="stylesheet">

@php
    $carousels = \App\Models\Carousel::where('is_active', true)->get();
@endphp

<section id="hero" class="position-relative" style="margin-top: 70px;">
  <!-- Carousel -->
  <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-inner">
      @foreach($carousels as $key => $carousel)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
          <img src="{{ asset($carousel->image) }}"
               class="d-block w-100 img-fluid"
               alt="Gambar {{ $key + 1 }}"
               style="max-height: 650px; object-fit: cover;">
        </div>
      @endforeach
    </div>

    <!-- Navigasi -->
    <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
  </div>

  <!-- Overlay Teks -->
  <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.5); z-index: 2;">
    <div class="container text-center text-white">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h2 class="fw-bold mb-3">Selamat datang di Website <span>Sanderz Entertainment</span></h2>
          <p class="fs-5">
            Kami percaya bahwa setiap acara memiliki cerita unik.<br>
            Sanderz Entertainment hadir untuk membantu Anda merangkai momen spesial yang tak hanya indah, tetapi juga penuh kesan.<br>
            Serahkan semua detail kepada kami, dan nikmati perayaan Anda tanpa khawatir.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta section-bg py-5">
  <div class="container text-center">
    <h2>Siap Merencanakan Acara Anda Berikutnya?</h2>
    <p class="mt-2">
      Biarkan <strong>Sanderz Entertainment</strong> menangani detailnya, <br>
      sehingga Anda dapat menikmati perayaan. Hubungi kami hari ini untuk penawaran personal!
    </p>
    <a class="btn btn-primary mt-4 px-4 py-2" href="{{ url('/pendaftaran') }}">
      Pesan Layanan Anda Sekarang
    </a>
  </div>
</section>

@endsection
