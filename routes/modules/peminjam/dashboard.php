<?php

use App\Http\Controllers\Peminjam\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'peminjam'])
    ->prefix('peminjam')
    ->name('peminjam.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });