<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Middleware\AdminAuth;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\Admin\CompanyProfileController;

Route::get('/', [HalamanController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
Route::get('/produk/{kategori}', [ProdukController::class, 'kategori'])->name('produk.kategori');
Route::get('/artikel', [HalamanController::class, 'artikel'])->name('artikel');
Route::get('/artikel/{article}', [HalamanController::class, 'artikelDetail'])->name('artikel.detail');
Route::get('/galeri', [HalamanController::class, 'galeri'])->name('galeri');
Route::view('/kontak', 'kontak')->name('kontak');


// ---------- Login / logout ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Halaman admin (dilindungi middleware) ----------
Route::prefix('admin')->name('admin.')->middleware(AdminAuth::class)->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/produk/cetak-pdf', [AdminProdukController::class, 'cetakPdf'])->name('produk.pdf');
    Route::resource('produk', AdminProdukController::class)->except('show');

    Route::resource('artikel', ArtikelController::class)
        ->except('show')
        ->parameters(['artikel' => 'article']);

        
    Route::resource('galeri', GaleriController::class)->parameters(['galeri' => 'gallery']);
    Route::resource('profil', CompanyProfileController::class)->except('show');
});