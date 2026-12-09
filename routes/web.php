<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLayananController;
use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\AdminProfilPerusahaanController;
use App\Http\Controllers\AdminGaleriController;
use App\Http\Controllers\AdminLaporanController;

Route::view('/', 'home')->name('home');

Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/layanan', [LayananController::class, 'index'])
    ->name('layanan');

Route::view('/kontak', 'kontak')->name('kontak');

// Login Admin
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

// Halaman yang dilindungi Middleware

// Halaman yang dilindungi Middleware
Route::middleware('admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('/layanan', AdminLayananController::class)
        ->except(['show'])
        ->names('admin.layanan');

    Route::resource('/artikel', AdminArtikelController::class)
        ->except(['show'])
        ->names('admin.artikel');

    Route::resource('/profil', AdminProfilPerusahaanController::class)
        ->except(['show'])
        ->names('admin.profil');
    
    Route::get('/laporan/layanan', [AdminLaporanController::class, 'layanan'])
    ->name('admin.laporan.layanan');

    Route::resource('/galeri', AdminGaleriController::class)
        ->except(['show'])
        ->names('admin.galeri');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');
});
