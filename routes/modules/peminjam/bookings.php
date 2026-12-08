<?php

use App\Http\Controllers\Peminjam\BookingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'peminjam'])
    ->prefix('peminjam')
    ->name('peminjam.')
    ->group(function () {
        Route::get('/bookings/{booking}/cetak', [BookingController::class, 'cetak'])->name('bookings.cetak');
        Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
    });