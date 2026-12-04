@extends('layouts.peminjam')

@section('title', 'Dashboard Peminjam')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Peminjam</h1>
            <p class="text-sm text-slate-500">Ringkasan aktivitas dan status peminjaman ruangan Anda.</p>
        </div>
        <a href="{{ route('peminjam.bookings.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
            + Ajukan Peminjaman
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Total Pengajuan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total_bookings'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-amber-600 uppercase">Menunggu (Pending)</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending_bookings'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-emerald-600 uppercase">Disetujui</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['approved_bookings'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-rose-600 uppercase">Ditolak</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">{{ $stats['rejected_bookings'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-indigo-600 uppercase">Ruangan Tersedia</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">{{ $stats['available_rooms'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-800">Pengajuan Terbaru Anda</h2>
            <a href="{{ route('peminjam.bookings.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Ruangan</th>
                        <th class="px-6 py-3 text-left font-medium">Tanggal</th>
                        <th class="px-6 py-3 text-left font-medium">Waktu</th>
                        <th class="px-6 py-3 text-left font-medium">Status</th>
                        <th class="px-6 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($recentBookings as$booking)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $booking->room->nama_ruangan }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $booking->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'approved')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Disetujui</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('peminjam.bookings.show', $booking) }}" class="text-indigo-600 hover:underline">Detail</a>
                                @if($booking->status === 'approved')
                                    <a href="{{ route('peminjam.bookings.cetak', $booking) }}" target="_blank" class="text-emerald-600 font-medium hover:underline">Cetak Bukti</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada riwayat pengajuan peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection