@extends('layouts.app')

@section('content')

<!-- ======= FAQ Section ======= -->
<section id="faq" class="faq py-5" style="margin-top: 80px;">
  <div class="container">

    <div class="section-header text-center mb-5">
      <h2 class="fw-bold" style="font-size: 2.5rem;">Pertanyaan yang Sering Diajukan</h2>
      <p class="text-muted" style="font-size: 1.2rem;">
        Berikut beberapa pertanyaan umum seputar layanan Sanderz Entertainment.
      </p>
    </div>

    <div class="faq-list">
      <div class="accordion" id="faqAccordion">

        <div class="accordion-item mb-3 shadow-sm rounded">
          <h2 class="accordion-header" id="faq1">
            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
              Apa saja jenis layanan yang ditawarkan oleh Sanderz Entertainment?
            </button>
          </h2>
          <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Kami menyediakan layanan event organizer untuk pernikahan, ulang tahun, konser, seminar, dan acara korporat lainnya.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 shadow-sm rounded">
          <h2 class="accordion-header" id="faq2">
            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
              Apakah saya bisa memesan layanan secara online?
            </button>
          </h2>
          <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Tentu! Anda bisa mengisi form pendaftaran acara di website kami dan tim kami akan segera menghubungi Anda.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 shadow-sm rounded">
          <h2 class="accordion-header" id="faq3">
            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
              Di wilayah mana saja Sanderz Entertainment melayani acara?
            </button>
          </h2>
          <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Kami melayani acara di wilayah Pontianak dan sekitarnya. Untuk luar kota, bisa dikonsultasikan lebih lanjut.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 shadow-sm rounded">
          <h2 class="accordion-header" id="faq4">
            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
              Bagaimana cara melihat dokumentasi acara yang sudah pernah ditangani?
            </button>
          </h2>
          <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Anda bisa melihat dokumentasi acara di halaman <a href="{{ url('/galeri') }}">Galeri</a>.
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>
<!-- End FAQ Section -->

@endsection
