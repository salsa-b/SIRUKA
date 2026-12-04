<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => Schema::hasTable('users') ? User::count() : 0,
            'rooms' => Schema::hasTable('rooms') ? DB::table('rooms')->count() : 0,
            'bookings' => Schema::hasTable('bookings') ? DB::table('bookings')->count() : 0,
        ];

        $rooms = Schema::hasTable('rooms')
            ? DB::table('rooms')->orderBy('id')->take(6)->get()
            : collect();

        return view('landing', compact('stats', 'rooms'));
    }
}
