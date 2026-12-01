<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogController;
// use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\Admin\DashboardController;

// Rute Pelanggan
Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/reservasi', [ReservasiController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
Route::get('/cek-status', [ReservasiController::class, 'cekForm'])->name('reservasi.cek');
Route::post('/cek-status', [ReservasiController::class, 'cekStatus'])->name('reservasi.cek.post');

// Rute Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::patch('/reservasi/{reservasi}/status', [DashboardController::class, 'updateStatus'])->name('reservasi.updateStatus');
});
