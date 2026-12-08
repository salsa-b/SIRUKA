@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Ringkasan Jurusan</p>
            <h1 class="siruka-page-title">Dashboard Admin</h1>
            <p class="siruka-page-subtitle">Pantau ketersediaan ruangan, pengajuan masuk, dan jadwal hari ini.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="siruka-primary-button self-start sm:self-auto">
            Tinjau Pengajuan
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <article class="admin-stat-card">
            <p>Total Ruangan</p>
            <strong class="text-blue-700">{{ $totalRuangan }}</strong>
            <span>{{ $stats['ruangan_maintenance'] ?? 0 }} dalam maintenance</span>
        </article>
        <article class="admin-stat-card">
            <p>Total Peminjam</p>
            <strong class="text-blue-700">{{ $totalPengguna }}</strong>
            <span>Akun mahasiswa terdaftar</span>
        </article>
        <article class="admin-stat-card">
            <p>Menunggu Persetujuan</p>
            <strong class="text-amber-600">{{ $bookingMenunggu }}</strong>
            <span>Pengajuan perlu ditinjau</span>
        </article>
        <article class="admin-stat-card">
            <p>Booking Hari Ini</p>
            <strong class="text-emerald-600">{{ $bookingHariIni }}</strong>
            <span>Jadwal disetujui hari ini</span>
        </article>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Pengajuan Menunggu Persetujuan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Lima pengajuan terbaru yang perlu segera ditinjau oleh admin.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-6 py-4">Peminjam</th>
                        <th class="px-6 py-4">Ruangan</th>
                        <th class="px-6 py-4">Tanggal &amp; Waktu</th>
                        <th class="px-6 py-4">Keperluan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($recentBookings as $b)
                        <tr class="transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $b->user->name }}</div>
                                <div class="text-xs text-slate-500 tabular-nums">{{ $b->user->nim_nip ?? $b->user->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800">{{ $b->room->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $b->room->gedung }} &bull; Lt. {{ $b->room->lantai }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($b->tanggal)->isoFormat('D MMM Y') }}</div>
                                <div class="text-xs font-semibold text-blue-600 tabular-nums">{{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }} WIB</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs">
                                <p class="text-xs line-clamp-2">{{ $b->keperluan }}</p>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $b) }}" class="siruka-pill siruka-pill-blue">
                                    Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                Tidak ada pengajuan yang menunggu persetujuan saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Jadwal Disetujui Hari Ini</h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ \Carbon\Carbon::today()->isoFormat('dddd, D MMMM Y') }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Ruangan</th>
                        <th class="px-6 py-4">Peminjam</th>
                        <th class="px-6 py-4">Keperluan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($todayBookings as $tb)
                        <tr class="transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold tabular-nums">
                                    {{ substr($tb->jam_mulai, 0, 5) }} - {{ substr($tb->jam_selesai, 0, 5) }} WIB
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $tb->room->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $tb->room->gedung }} &bull; Lt. {{ $tb->room->lantai }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ $tb->user->name }}</div>
                                <div class="text-xs text-slate-500 tabular-nums">{{ $tb->jumlah_peserta }} peserta</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs">
                                <p class="text-xs line-clamp-2">{{ $tb->keperluan }}</p>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="room-actions">
                                    <a href="{{ route('admin.bookings.show', $tb) }}" class="siruka-pill siruka-pill-slate">Detail</a>
                                    <a href="{{ route('admin.bookings.cetak', $tb) }}" target="_blank" class="siruka-pill siruka-pill-emerald">Cetak</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada peminjaman ruangan yang dijadwalkan hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
