<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@500;700&display=swap"
    rel="stylesheet">

<!-- Vendor CSS -->
<link href="{{ asset('frontend/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/vendor/aos/aos.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

<!-- Main Template CSS -->
<link href="{{ asset('frontend/css/main.css') }}" rel="stylesheet">

<!-- Custom Internal CSS -->
<style>
    /* Font utama */
    body {
        font-family: 'Open Sans', sans-serif !important;
        font-weight: 400;
        color: #333;
    }

    /* Heading menggunakan Poppins */
    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: 'Poppins', sans-serif !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px;
    }

    /* Warna khusus untuk span di heading */
    h2 span,
    h1 span {
        color: #ffb400;
        /* Warna emas */
    }

    /* Logo besar di navbar */
    .logo img {
        height: 80px !important;
        width: auto;
    }

    /* Galeri */
    .gallery .gallery-item {
        overflow: hidden;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .gallery .gallery-item:hover {
        transform: scale(1.03);
    }

    .gallery img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    /* Carousel Gambar */
    .carousel-item img {
        height: 600px;
        object-fit: cover;
        width: 100%;
    }

    .carousel-caption h1,
    .carousel-caption p {
        color: white;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.6);
    }

    /* Navbar teks lebih besar */
    .navbar ul li a {
        font-size: 1rem;
        font-weight: 500;
    }

    /* Tombol Pesan Layanan */
    .btn-pesan {
        font-size: 1rem;
        padding: 10px 20px;
        font-weight: 600;
        border-radius: 50px;
    }

    /* Responsive Galeri */
    @media (max-width: 768px) {
        .gallery img {
            height: 180px;
        }

        .carousel-item img {
            height: 300px;
        }
    }

      .gslide-image img {
    width: auto !important;
    height: auto !important;
    max-width: 90vw;
    max-height: 80vh;
    object-fit: contain;
    display: block;
    margin: 0 auto;
  }

  .gslide-image {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
  }
</style>

<!-- Glightbox -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lightbox = GLightbox({
            selector: '.glightbox'
        });
    });
</script>

<!-- Bootstrap JS -->
<script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
