@extends('layouts.peminjam')

@section('title', 'Riwayat Pengajuan Booking')

@section('content')
<div class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Aktivitas Peminjaman</p>
            <h1 class="siruka-page-title">Riwayat Pengajuan Booking</h1>
            <p class="siruka-page-subtitle">Pantau status verifikasi pengajuan Anda, cetak bukti izin, atau ubah pengajuan yang masih menunggu.</p>
        </div>
        <a href="{{ route('peminjam.bookings.create') }}" class="siruka-primary-button self-start sm:self-auto">
            + Ajukan Peminjaman Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <form action="{{ route('peminjam.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="siruka-label">Status Pengajuan</label>
                <select name="status" class="siruka-field">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Persetujuan</option>
                    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                    <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>

            <div>
                <label class="siruka-label">Tanggal Peminjaman</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="siruka-field">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['status', 'tanggal']))
                    <a href="{{ route('peminjam.bookings.index') }}" class="siruka-secondary-button">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-bold text-slate-900">Daftar Riwayat Pengajuan</h2>
            <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $bookings->total() }} pengajuan tercatat</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-6 py-4">Ruangan</th>
                        <th class="px-6 py-4">Tanggal &amp; Waktu</th>
                        <th class="px-6 py-4">Peserta</th>
                        <th class="px-6 py-4">Keperluan Kegiatan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($bookings as $booking)
                        <tr class="transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $booking->room->nama }}</div>
                                <div class="text-xs text-slate-500 mt-1">{{ $booking->room->gedung }} &bull; Lt. {{ $booking->room->lantai }} ({{ $booking->room->kode }})</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($booking->tanggal)->isoFormat('dddd, D MMM Y') }}</div>
                                <div class="text-xs font-semibold text-blue-700 mt-1 tabular-nums">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 tabular-nums">
                                    {{ $booking->jumlah_peserta }} Orang
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs">
                                <p class="text-xs leading-relaxed line-clamp-2" title="{{ $booking->keperluan }}">{{ $booking->keperluan }}</p>
                                @if($booking->status === 'ditolak' && $booking->alasan_penolakan)
                                    <details class="mt-2">
                                        <summary class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">
                                            Lihat Catatan Penolakan
                                        </summary>
                                        <div class="mt-1.5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 leading-relaxed">
                                            <span class="font-semibold">Alasan:</span> {{ $booking->alasan_penolakan }}
                                        </div>
                                    </details>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $booking->status_badge_class }}">
                                    {{ $booking->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="room-actions">
                                    <a href="{{ route('peminjam.bookings.show', $booking) }}" class="siruka-pill siruka-pill-slate">
                                        Detail
                                    </a>

                                    @if($booking->status === 'disetujui')
                                        <a href="{{ route('peminjam.bookings.cetak', $booking) }}" target="_blank" class="siruka-pill siruka-pill-emerald">
                                            Cetak Bukti
                                        </a>
                                    @endif

                                    @if($booking->status === 'menunggu')
                                        <a href="{{ route('peminjam.bookings.edit', $booking) }}" class="siruka-pill siruka-pill-blue">
                                            Ubah
                                        </a>

                                        <form action="{{ route('peminjam.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan booking ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="siruka-pill siruka-pill-rose">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="text-base font-bold text-slate-800">Belum ada riwayat booking</p>
                                <p class="text-sm text-slate-500 mt-1.5">Pengajuan peminjaman ruangan yang Anda kirim akan muncul di sini.</p>
                                <div class="mt-5">
                                    <a href="{{ route('peminjam.bookings.create') }}" class="siruka-primary-button">
                                        Mulai Pinjam Ruangan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $bookings->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
