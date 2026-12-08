<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->query('end_date', now()->endOfMonth()->toDateString());
        $status    = $request->query('status');

        $bookings = Booking::with(['user', 'room'])
            ->whereBetween('tanggal_pinjam', [$startDate, $endDate])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('tanggal_pinjam')
            ->orderBy('jam_mulai')
            ->get();

        $summary = [
            'total'    => $bookings->count(),
            'approved' => $bookings->where('status', 'approved')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count(),
            'pending'  => $bookings->where('status', 'pending')->count(),
        ];

        return view('admin.reports.index', compact('bookings', 'summary', 'startDate', 'endDate', 'status'));
    }

    public function print(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->query('end_date', now()->endOfMonth()->toDateString());
        $status    = $request->query('status');

        $bookings = Booking::with(['user', 'room'])
            ->whereBetween('tanggal_pinjam', [$startDate, $endDate])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('tanggal_pinjam')
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.reports.print', compact('bookings', 'startDate', 'endDate', 'status'));
    }
}