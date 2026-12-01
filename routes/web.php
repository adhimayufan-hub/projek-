<?php
use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\ReservasiController;
=======
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\Admin\DashboardController;
>>>>>>> e84ebd2ea2fd2e1bcb29487a5737eae872f0259b

// Rute Pelanggan
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/reservasi', [ReservasiController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
Route::get('/cek-status', [ReservasiController::class, 'cekForm'])->name('reservasi.cek');
Route::post('/cek-status', [ReservasiController::class, 'cekStatus'])->name('reservasi.cek.post');

// Rute Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::patch('/reservasi/{reservasi}/status', [DashboardController::class, 'updateStatus'])->name('reservasi.updateStatus');
});

<<<<<<< HEAD
Route::get('/reservasi', [ReservasiController::class, 'index'])
    ->name('reservasi.index');

Route::post('/reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store');
=======
Route::get('/reservasi/invoice/{id}', [ReservasiController::class, 'invoice'])->name('reservasi.invoice');

// Rute untuk ganti bahasa
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/reservasi/{reservasi}/status', [DashboardController::class, 'updateStatus'])->name('reservasi.updateStatus');

    Route::get('/reservasi/{reservasi}', [DashboardController::class, 'show'])->name('reservasi.show');
    
    Route::resource('games', \App\Http\Controllers\Admin\GameController::class);
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::resource('games', \App\Http\Controllers\Admin\GameController::class);
    
    
    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriGameController::class);

        
    Route::get('/riwayat-reservasi', [DashboardController::class, 'riwayat'])->name('reservasi.riwayat');

});

Route::get('/reservasi/{reservasi}', [DashboardController::class, 'show'])->name('reservasi.show');

Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');


    Route::get('/riwayat-reservasi', [DashboardController::class, 'riwayat'])->name('reservasi.riwayat');


Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
>>>>>>> e84ebd2ea2fd2e1bcb29487a5737eae872f0259b
