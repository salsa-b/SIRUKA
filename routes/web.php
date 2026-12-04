<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/modules/admin/rooms.php';
require __DIR__.'/modules/admin/facilities.php';
require __DIR__.'/modules/admin/schedules.php';
require __DIR__.'/modules/peminjam/rooms.php';
require __DIR__.'/modules/peminjam/dashboard.php';
require __DIR__.'/modules/peminjam/bookings.php';
require __DIR__.'/modules/admin/dashboard.php';
require __DIR__.'/modules/admin/bookings.php';
require __DIR__.'/modules/admin/reports.php';
