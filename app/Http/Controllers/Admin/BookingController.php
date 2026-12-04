<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $bookings = Booking::with(['user', 'room'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya pengajuan berstatus pending yang dapat disetujui.']);
        }

        // Validasi ulang agar tidak ada dua pengajuan di slot yang sama disetujui bersamaan
        $conflict = Booking::where('room_id', $booking->room_id)
            ->whereDate('tanggal_pinjam', $booking->tanggal_pinjam)
            ->where('status', 'approved')
            ->where('id', '!=', $booking->id)
            ->where(function ($query) use ($booking) {
                $query->where('jam_mulai', '<', $booking->jam_selesai)
                      ->where('jam_selesai', '>', $booking->jam_mulai);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['status' => 'Gagal menyetujui: sudah ada peminjaman lain yang disetujui pada slot waktu tersebut.']);
        }

        $booking->update([
            'status'           => 'approved',
            'alasan_penolakan' => null,
        ]);

        return back()->with('success', 'Pengajuan peminjaman ruangan telah disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Hanya pengajuan berstatus pending yang dapat ditolak.']);
        }

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:500'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $booking->update([
            'status'           => 'rejected',
            'alasan_penolakan' => $validated['alasan_penolakan'],
        ]);

        return back()->with('success', 'Pengajuan peminjaman ruangan telah ditolak.');
    }
}