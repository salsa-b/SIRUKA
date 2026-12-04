<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/modules/admin/rooms.php';
require __DIR__.'/modules/admin/facilities.php';
require __DIR__.'/modules/admin/schedules.php';
require __DIR__.'/modules/peminjam/rooms.php';
