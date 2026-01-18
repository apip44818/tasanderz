@extends('layouts.app')

@section('content')

<!-- ======= Kontak Section ======= -->
<section id="kontak" class="contact py-5" style="margin-top: 80px;">
  <div class="container">

    <div class="section-header">
      <h2>Hubungi Kami</h2>
      <p>Silakan hubungi kami melalui informasi berikut atau kirim pesan langsung melalui form di bawah ini.</p>
    </div>

    <div class="row gy-4">

      <div class="col-lg-5 d-flex align-items-stretch">
        <div class="info">
          <div class="address">
            <i class="bi bi-geo-alt"></i>
            <h4>Lokasi:</h4>
            <p>Jl. Contoh Alamat No.123, Pontianak, Kalimantan Barat</p>
          </div>

          <div class="email">
            <i class="bi bi-envelope"></i>
            <h4>Email:</h4>
            <a href="mailto:akunjokowi@gmail.com"> @akunjokowi99.com</a>
          </div>

          <div class="phone">
            <i class="bi bi-phone"></i>
            <h4>WhatsApp:</h4>
            <p>
              <a href="https://wa.me/62895331910457" target="_blank">+62 895331910457</a>
            </p>
          </div>

          <div class="instagram">
            <i class="bi bi-instagram"></i>
            <h4>Instagram:</h4>
            <p>
              <a href="https://instagram.com/sanderz_entertainment" target="_blank">@sanderz_entertainment</a>
            </p>
          </div>
        </div>
      </div>

      <div class="col-lg-7 mt-5 mt-lg-0 d-flex align-items-stretch">
        <form action="#" method="post" class="php-email-form">
          <div class="row">
            <div class="form-group col-md-6">
              <label for="name">Nama Anda</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label for="email">Email Anda</label>
              <input type="email" name="email" class="form-control" required>
            </div>
          </div>
          <div class="form-group">
            <label for="subject">Subjek</label>
            <input type="text" name="subject" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="message">Pesan</label>
            <textarea name="message" rows="6" class="form-control" required></textarea>
          </div>
          <div class="text-center"><button type="submit">Kirim Pesan</button></div>
        </form>
      </div>

    </div>
  </div>
</section>
<!-- End Kontak Section -->

@endsection
