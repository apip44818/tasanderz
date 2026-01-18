<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\Admin\CarouselController;

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/carousel', [\App\Http\Controllers\Admin\CarouselController::class, 'index'])->name('carousel.index');
    // Tambah route store, update, delete kalau diperlukan
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('carousel', CarouselController::class)->only(['index', 'store', 'destroy']);
});



Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.form');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/carousel', [CarouselController::class, 'index'])->name('admin.carousel.index');
    Route::post('/carousel', [CarouselController::class, 'store'])->name('admin.carousel.store');
});

// ================= FRONTEND =================
Route::get('/', fn () => view('pages.frontend.index'));
Route::get('/kontak', fn () => view('includes.frontend.kontak'))->name('kontak');
Route::get('/faq', fn () => view('includes.frontend.faq'))->name('faq');
Route::get('/galeri', [DocumentationController::class, 'galeri'])->name('galeri');
Route::get('/galeri', [DocumentationController::class, 'galeri'])->name('galeri.index');

Route::get('/testimoni', [TestimoniController::class, 'index'])->name('testimoni');
Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');

// ================= AUTHENTICATED =================
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Documentation
    Route::resource('documentation', DocumentationController::class);
    Route::delete('/documentation/image/{id}', [DocumentationController::class, 'destroyImage'])->name('documentation.image.destroy');


    // Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');

    // Registrasi
    Route::get('/registrasi', [RegistrasiController::class, 'index'])->name('registrasi.index');
    Route::get('/registrasi/create', [RegistrasiController::class, 'create'])->name('registrasi.create');
    Route::post('/registrasi/store', [RegistrasiController::class, 'store'])->name('registrasi.store');

    // Kegiatan
    Route::get('/kegiatan/index', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan/store', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/kegiatan/edit/{id}', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('/kegiatan/update/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');

    // User Management
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Admin Testimoni (Approve)
    Route::prefix('admin')->group(function () {
        Route::get('/testimoni', [TestimoniController::class, 'adminIndex'])->name('admin.testimoni.index');
        Route::put('/testimoni/{id}/approve', [TestimoniController::class, 'approve'])->name('admin.testimoni.approve');
        Route::put('/testimoni/{id}/approve', [TestimoniController::class, 'approve'])->name('testimoni.approve');
        Route::delete('/admin/testimoni/{id}', [TestimoniController::class, 'destroy'])->name('testimoni.destroy');
    });

// FRONTEND (Form Pendaftaran)
Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

// BACKEND (Admin Lihat Data)
Route::get('/admin/pendaftaran', [PendaftaranController::class, 'adminIndex'])->name('admin.pendaftaran.index');
Route::delete('/admin/pendaftaran/{id}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

Route::prefix('admin')->group(function () {
    Route::get('/pendaftaran/acc/{id}', [PendaftaranController::class, 'acc'])->name('pendaftaran.acc');
    Route::delete('/pendaftaran/{id}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
});






});

// Auth scaffolding (Laravel Breeze/Fortify/etc)
require __DIR__.'/auth.php';
