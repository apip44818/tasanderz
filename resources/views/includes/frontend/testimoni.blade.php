@extends('layouts.app')

@section('content')

<!-- ======= Testimoni Section ======= -->
<section id="testimoni" class="testimonials section-bg py-5" style="margin-top: 80px;">
  <div class="container">

    <div class="section-header text-center mb-5">
      <h2 class="fw-bold" style="font-size: 2.5rem;">Testimoni Pelanggan</h2>
      <p class="text-muted" style="font-size: 1.2rem;">
        Apa kata pelanggan kami tentang layanan <strong>Sanderz Entertainment?</strong>
      </p>
    </div>

    <!-- Form Testimoni -->
    <form action="{{ route('testimoni.store') }}" method="POST" class="mb-5 p-4 shadow-sm rounded bg-white">
        @csrf
        <h4 class="fw-bold mb-3">Kirim Testimoni Anda</h4>
        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Anda" required>
        </div>
        <div class="mb-3">
            <label for="profesi" class="form-label fw-semibold">Profesi</label>
            <input type="text" name="profesi" id="profesi" class="form-control" placeholder="Profesi Anda" required>
        </div>
        <div class="mb-3">
            <label for="pesan" class="form-label fw-semibold">Testimoni</label>
            <textarea name="pesan" id="pesan" class="form-control" rows="3" placeholder="Tuliskan pengalaman Anda..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary px-4 py-2">Kirim Testimoni</button>
    </form>

    <!-- Slider Testimoni -->
    <div class="slides-2 swiper">
      <div class="swiper-wrapper">

        @foreach($testimonis as $t)
          <div class="swiper-slide">
            <div class="testimonial-wrap">
              <div class="testimonial-item p-4 shadow-sm bg-white rounded text-center">
                <img src="{{ asset('frontend/img/projects/construction-1.jpg') }}" class="testimonial-img rounded-circle mb-3" alt="" style="width: 80px; height: 80px; object-fit: cover;">
                <h3 class="fw-bold">{{ $t->nama }}</h3>
                <h4 class="text-muted">{{ $t->profesi }}</h4>
                <div class="stars text-warning mb-2">
                  @for($i = 0; $i < 5; $i++)<i class="bi bi-star-fill"></i>@endfor
                </div>
                <p class="fst-italic">
                  <i class="bi bi-quote quote-icon-left"></i>
                  {{ $t->pesan }}
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>
          </div>
        @endforeach

      </div>
      <div class="swiper-pagination mt-3"></div>
    </div>

  </div>
</section>
<!-- End Testimoni Section -->

@endsection
