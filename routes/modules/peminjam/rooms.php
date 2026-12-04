<?php

use App\Http\Controllers\Peminjam\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/peminjam/rooms', [RoomController::class, 'index'])
    ->name('peminjam.rooms.index');
Route::get('/peminjam/rooms/{room}', [RoomController::class, 'show'])
    ->whereNumber('room')
    ->name('peminjam.rooms.show');
