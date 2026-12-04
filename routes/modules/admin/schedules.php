<?php

use App\Http\Controllers\Admin\RoomScheduleController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('schedules', RoomScheduleController::class);
    });
