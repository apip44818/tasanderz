<!-- ======= Navbar ======= -->
<header id="header" class="header d-flex align-items-center fixed-top shadow-sm bg-white py-3">
  <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

    <a href="{{ url('/') }}" class="logo d-flex align-items-center">
      <img src="{{ asset('frontend/img/sanderzlogo.png') }}" alt="Logo" style="height: 95px; width: auto;">
      <h4 class="ms-3 mb-0 fw-bold text-dark" style="font-size: 2rem;">Sanderz Entertainment</h4>
    </a>

    <nav id="navbar" class="navbar">
      <ul class="d-flex align-items-center gap-4" style="font-size: 1.1rem;">
        <li>
          <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active fw-bold text-primary' : 'text-dark' }}">Beranda</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle {{ Request::is('galeri*') ? 'fw-bold text-primary' : 'text-dark' }}" href="#" id="navbarDropdownKegiatan" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Kegiatan
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownKegiatan">
            @foreach ($list_kegiatan as $kegiatan)
              <li>
                <a class="dropdown-item" href="{{ route('galeri.index', ['kegiatan_id' => $kegiatan->id]) }}">
                  {{ $kegiatan->nama }}
                </a>
              </li>
            @endforeach
          </ul>
        </li>

        <li>
          <a href="{{ url('/galeri') }}" class="{{ Request::is('galeri') ? 'active fw-bold text-primary' : 'text-dark' }}">Galeri</a>
        </li>
        <li>
          <a href="{{ url('/testimoni') }}" class="{{ Request::is('testimoni') ? 'active fw-bold text-primary' : 'text-dark' }}">Testimoni</a>
        </li>
        <li>
          <a href="{{ url('/faq') }}" class="{{ Request::is('faq') ? 'active fw-bold text-primary' : 'text-dark' }}">FAQ</a>
        </li>
      </ul>
    </nav><!-- .navbar -->

    <a href="{{ url('/pendaftaran') }}" class="btn btn-warning rounded-pill text-white px-4 py-2" style="font-size: 1.05rem;">
      Pesan Layanan
    </a>

  </div>
</header>
<!-- End Navbar -->
