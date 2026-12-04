<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total_bookings'    => Booking::where('user_id', $userId)->count(),
            'pending_bookings'  => Booking::where('user_id', $userId)->where('status', 'pending')->count(),
            'approved_bookings' => Booking::where('user_id', $userId)->where('status', 'approved')->count(),
            'rejected_bookings' => Booking::where('user_id', $userId)->where('status', 'rejected')->count(),
            'available_rooms'   => Room::where('status', 'tersedia')->count(),
        ];

        $recentBookings = Booking::with('room')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('peminjam.dashboard', compact('stats', 'recentBookings'));
    }
}