<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CultureController;
use App\Http\Controllers\BudayaDetailController;



// TARUH DI ATAS ROUTE LAIN!

// Route::get('/test-search', [CultureController::class, 'testBoyerMoore']);
// Halaman depan
Route::get('/', function () { 
    return view('welcome'); 
    
});

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Dashboard Admin (Hanya bisa diakses jika sudah login)
Route::middleware(['auth'])->group(function () {
    
    Route::get('/admin/dashboard', [CultureController::class, 'adminIndex'])->name('admin.dashboard');
    Route::post('/admin/kategori', [CultureController::class, 'storeKategori'])->name('kategori.store');
    Route::delete('/admin/kategori/{uri}', [CultureController::class, 'destroyKategori'])->name('kategori.destroy');
    Route::put('/admin/kategori/{uri}', [CultureController::class, 'updateKategori'])->name('kategori.update');
    
    Route::get('/admin/kategori/{category}/individu', [CultureController::class, 'adminShowIndividu'])->name('admin.individu.index');
    Route::post('/admin/kategori/{category}/individu', [CultureController::class, 'storeIndividu'])->name('individu.store');
    Route::put('/admin/kategori/{category}/individu/{uri}', [CultureController::class, 'updateIndividu'])->name('individu.update');
    Route::delete('/admin/individu/{uri}', [CultureController::class, 'destroyIndividu'])->name('individu.destroy');

    // Menampilkan halaman form pengeditan
    Route::get('/kebudayaan/detail/{id}/edit', [BudayaDetailController::class, 'edit'])->name('budaya.detail.edit');
    
    // Memproses data update yang dikirim form
    Route::put('/kebudayaan/detail/{id}', [BudayaDetailController::class, 'update'])->name('budaya.detail.update');
    
    // Memproses penghapusan foto di dalam galeri
    Route::delete('/kebudayaan/detail/gallery/{gallery_id}', [BudayaDetailController::class, 'destroyGallery'])->name('budaya.gallery.destroy');
});



// navbar
Route::get('/tentang', function () {
    return view('about');
});

Route::get('/kontak', function () {
    return view('contact');
});

Route::get('/test-data', [CultureController::class, 'testOntology']);


// Ganti baris yang lama dengan ini
Route::get('/kebudayaan', [CultureController::class, 'index']);

// Halaman daftar individu berdasarkan kategori
Route::get('/kebudayaan/{category}', [CultureController::class, 'showCategory']);
// Menggunakan slug atau nama entitas
Route::get('/kebudayaan/detail/{id}', [CultureController::class, 'showDetail'])->name('budaya.detail');
// Rute Detail (Akses Publik / semua pengunjung bisa lihat)
// Route::get('/kebudayaan/detail/{id}', [BudayaDetailController::class, 'show'])->name('budaya.detail');
Route::get('/kebudayaan/detail/{id}', [BudayaDetailController::class, 'show'])->name('budaya.detail');

// 2. Route yang menggunakan parameter diletakkan di bawahnya
Route::get('/kebudayaan/{category}', [CultureController::class, 'showCategory'])->name('kebudayaan.category');

// Rute Fitur Pencarian Kebudayaan Ontologi & Boyer-Moore
Route::get('/search', [CultureController::class, 'search'])->name('culture.search');

// Rute Detail Kebudayaan (Jika diperlukan nanti)
Route::get('/kebudayaan/detail/{nama}', [BudayaDetailController::class, 'show'])->name('culture.detail');
