@extends('layouts.app')

@section('content')

<!-- ======= Testimoni Section ======= -->
<section id="testimoni" class="section-bg py-5" style="margin-top: 80px; background-color: #f9f9f9;">
  <div class="container">

    <!-- Header -->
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
            <label for="rating" class="form-label fw-semibold">Rating</label>
            <select name="rating" id="rating" class="form-select" required>
                <option value="">-- Pilih Rating --</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}">{{ $i }} Bintang</option>
                @endfor
            </select>
        </div>

        <div class="mb-3">
            <label for="pesan" class="form-label fw-semibold">Testimoni</label>
            <textarea name="pesan" id="pesan" class="form-control" rows="3" placeholder="Tuliskan pengalaman Anda..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary px-4 py-2">Kirim Testimoni</button>
    </form>

    <!-- Testimoni Grid -->
    <div class="row">
        @forelse($testimonis as $testimoni)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow rounded">
                    <div class="card-body text-center">
                        <div class="bg-primary-subtle d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:70px; height:70px;">
                            <i class="bi bi-person-circle fs-2 text-primary"></i>
                        </div>
                        <h5 class="card-title mb-0">{{ $testimoni->nama }}</h5>
                        <p class="text-muted mb-1">{{ $testimoni->profesi }}</p>

                        <!-- Rating -->
                        <div class="mb-2">
                            @for ($i = 1; $i <= 5; $i++)
                                @if($i <= $testimoni->rating)
                                    <i class="bi bi-star-fill text-warning"></i>
                                @else
                                    <i class="bi bi-star text-warning"></i>
                                @endif
                            @endfor
                        </div>

                        <blockquote class="blockquote mb-0 fst-italic">
                            <i class="bi bi-quote quote-icon-left"></i>
                            {{ $testimoni->pesan }}
                            <i class="bi bi-quote quote-icon-right"></i>
                        </blockquote>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">Belum ada testimoni yang ditampilkan.</p>
            </div>
        @endforelse
    </div>

  </div>
</section>
<!-- End Testimoni Section -->

@endsection
