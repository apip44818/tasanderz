<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <img src="{{ asset('backend/img/sanderzlogo.png') }}" alt="" class="img-fluid"
            style="max-width: 80px; height: auto;" />
    </a>


    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Route::is('dashboard.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <li class="nav-item {{ Route::is('documentation.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('documentation.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dokumentasi</span></a>
    </li>

    <li class="nav-item {{ Route::is('registrasi.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('registrasi.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Registrasi</span></a>
    </li>

    <li class="nav-item {{ Route::is('user.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('user.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>User</span></a>
    </li>

    {{-- <li class="nav-item {{ Route::is('kategori.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('kategori.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Kategori</span></a>
    </li> --}}
    <li class="nav-item {{ Route::is('kegiatan.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('kegiatan.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Kegiatan</span></a>
    </li>

    <li class="nav-item {{ Route::is('admin.pendaftaran.index') ? 'active' : '' }}">
   <a class="nav-link" href="{{ route('admin.pendaftaran.index') }}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Pendaftaran Acara</span></a>
</li>


    <li class="nav-item {{ Route::is('testimoni.index') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('admin.testimoni.index') }}">
        <i class="fas fa-fw fa-comments"></i>
        <span>Testimoni</span>
    </a>
    </li>

    <li class="nav-item {{ Route::is('carousel.index') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('admin.carousel.index') }}">
        <i class="fas fa-fw fa-images"></i>
        <span>Carousel</span>
    </a>
</li>







    <!-- Divider -->

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>



</ul>
