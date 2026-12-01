<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservasiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reservasi', [ReservasiController::class, 'index'])
    ->name('reservasi.index');

Route::post('/reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store');