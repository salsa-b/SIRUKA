@extends('layouts.peminjam')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('peminjam.bookings.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali</a>
        @if($booking->status === 'approved')
            <a href="{{ route('peminjam.bookings.cetak', $booking) }}" target="_blank"
               class="px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700">
                Cetak Surat Bukti
            </a>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Detail Pengajuan #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</h1>
                <p class="text-xs text-slate-400">Diajukan pada {{ $booking->created_at->format('d M Y H:i') }}</p>
            </div>
            @if($booking->status === 'approved')
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Disetujui</span>
            @elseif($booking->status === 'rejected')
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">Ditolak</span>
            @else
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Menunggu Persetujuan</span>
            @endif
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500">Nama Ruangan</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->room->code }} - {{ $booking->room->name }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Lokasi</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->room->building }} (Lantai {{ $booking->room->floor }})</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tanggal Peminjaman</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->tanggal_pinjam->translatedFormat('l, d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Waktu Penggunaan</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-slate-500">Keperluan</dt>
                <dd class="text-slate-800 mt-1 p-3 bg-slate-50 rounded-lg">{{ $booking->keperluan }}</dd>
            </div>

            @if($booking->status === 'rejected' && $booking->alasan_penolakan)
                <div class="sm:col-span-2">
                    <dt class="text-rose-600 font-medium">Alasan Penolakan Admin</dt>
                    <dd class="text-rose-800 mt-1 p-3 bg-rose-50 border border-rose-200 rounded-lg">{{ $booking->alasan_penolakan }}</dd>
                </div>
            @endif
        </dl>
    </div>
</div>
@endsection