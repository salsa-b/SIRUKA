<?php

use App\Http\Controllers\Admin\FacilityController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('facilities', FacilityController::class);
    });
