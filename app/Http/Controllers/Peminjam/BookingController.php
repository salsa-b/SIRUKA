<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('peminjam.bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $rooms = Room::where('is_active', true)->orderBy('name')->get();
        $selectedRoomId =$request->query('room_id');

        return view('peminjam.bookings.create', compact('rooms', 'selectedRoomId'));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'room_id'        => ['required', 'exists:rooms,id'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai'      => ['required', 'date_format:H:i'],
            'jam_selesai'    => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'keperluan'      => ['required', 'string', 'max:500'],
        ], [
            'tanggal_pinjam.after_or_equal' => 'Tanggal peminjaman tidak boleh kurang dari hari ini.',
            'jam_selesai.after'             => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        // 1. Cek bentrok dengan peminjaman lain yang sudah disetujui (approved)
        $bookingConflict = Booking::where('room_id',$validated['room_id'])
            ->whereDate('tanggal_pinjam', $validated['tanggal_pinjam'])
            ->where('status', 'approved')
            ->where(function ($query) use ($validated) {
                $query->where('jam_mulai', '<',$validated['jam_selesai'])
                      ->where('jam_selesai', '>', $validated['jam_mulai']);
            })
            ->exists();

        if ($bookingConflict) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai' => 'Ruangan sudah dibooking dan disetujui pada tanggal dan rentang jam tersebut.']);
        }

        // 2. Cek bentrok dengan jadwal rutin ruangan (RoomSchedule)
        $hariMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $dayOfWeek = Carbon::parse($validated['tanggal_pinjam'])->dayOfWeek;
        $namaHari  = $hariMap[$dayOfWeek];

        $scheduleConflict = RoomSchedule::where('room_id',$validated['room_id'])
            ->where('hari', $namaHari)
            ->where(function ($query) use ($validated) {
                $query->where('jam_mulai', '<',$validated['jam_selesai'])
                      ->where('jam_selesai', '>', $validated['jam_mulai']);
            })
            ->exists();

        if ($scheduleConflict) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai' => "Ruangan sedang digunakan untuk jadwal rutin pada hari {$namaHari} di jam tersebut."]);
        }

        Booking::create([
            'user_id'        => Auth::id(),
            'room_id'        => $validated['room_id'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'jam_mulai'      => $validated['jam_mulai'],
            'jam_selesai'    => $validated['jam_selesai'],
            'keperluan'      => $validated['keperluan'],
            'status'         => 'pending',
        ]);

        return redirect()
            ->route('peminjam.bookings.index')
            ->with('success', 'Pengajuan peminjaman ruangan berhasil dikirim dan menunggu persetujuan Admin.');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);$booking->load('room');

        return view('peminjam.bookings.show', compact('booking'));
    }

    public function cetak(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if($booking->status !== 'approved', 403, 'Surat bukti hanya dapat dicetak untuk peminjaman yang sudah disetujui.');

        $booking->load(['user', 'room']);

        return view('peminjam.bookings.cetak', compact('booking'));
    }
}