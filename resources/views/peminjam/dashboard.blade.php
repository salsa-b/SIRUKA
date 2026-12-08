@extends('layouts.peminjam')

@section('title', 'Dashboard Peminjam')

@section('content')
<div class="space-y-8">

    <section class="peminjam-dashboard-hero relative overflow-hidden rounded-2xl text-white p-7 sm:p-10 shadow-md">
        <div class="relative z-10 max-w-2xl space-y-4">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold bg-white/15 text-blue-100 border border-white/25">
                Portal Peminjaman Ruangan &bull; Ilkom Unila
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                Selamat datang, {{ auth()->user()->name }}
            </h1>
            <p class="text-sm sm:text-base text-blue-100 leading-relaxed">
                Pantau status pengajuan peminjaman ruangan Anda secara berkala, atau temukan ruang kuliah, laboratorium, dan ruang seminar yang tersedia untuk kegiatan Anda.
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
    </section>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <article class="admin-stat-card">
            <p>Menunggu Persetujuan</p>
            <strong class="text-amber-600">{{ $stats['menunggu'] }}</strong>
            <span>Sedang ditinjau admin jurusan</span>
        </article>

        <article class="admin-stat-card">
            <p>Pengajuan Disetujui</p>
            <strong class="text-emerald-600">{{ $stats['disetujui'] }}</strong>
            <span>Jadwal ruangan siap digunakan</span>
        </article>

        <article class="admin-stat-card">
            <p>Pengajuan Ditolak</p>
            <strong class="text-rose-600">{{ $stats['ditolak'] }}</strong>
            <span>Alasan penolakan tersedia di riwayat</span>
        </article>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">Jadwal Peminjaman Terdekat Anda</h2>
                <p class="text-xs text-slate-500 mt-1">Ringkasan peminjaman aktif dan menunggu persetujuan yang akan datang.</p>
            </div>
            <a href="{{ route('peminjam.bookings.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                Lihat Semua Riwayat &rarr;
            </a>
        </div>

        <div class="p-6">
            @if($upcomingBookings->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($upcomingBookings as $ub)
                        <article class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200 flex flex-col justify-between gap-5 hover:border-blue-300 transition-colors">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $ub->status_badge_class }}">
                                        {{ $ub->status_label }}
                                    </span>
                                    <span class="text-xs font-semibold text-blue-700 tabular-nums">
                                        {{ substr($ub->jam_mulai, 0, 5) }} - {{ substr($ub->jam_selesai, 0, 5) }} WIB
                                    </span>
                                </div>

                                <div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $ub->room->nama }}</h3>
                                    <p class="text-xs text-slate-500 mt-1">{{ $ub->room->gedung }} &bull; Lantai {{ $ub->room->lantai }}</p>
                                </div>

                                <div class="p-3.5 rounded-xl bg-white border border-slate-200/80 space-y-1.5">
                                    <p class="text-xs font-medium text-slate-700 leading-relaxed line-clamp-2">"{{ $ub->keperluan }}"</p>
                                    <p class="text-xs text-slate-500 tabular-nums">Estimasi {{ $ub->jumlah_peserta }} peserta</p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-200 space-y-3">
                                <p class="text-xs font-semibold text-slate-700">
                                    {{ \Carbon\Carbon::parse($ub->tanggal)->isoFormat('dddd, D MMMM Y') }}
                                </p>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('peminjam.bookings.show', $ub) }}" class="siruka-pill siruka-pill-slate">
                                        Rincian
                                    </a>
                                    @if($ub->status === 'disetujui')
                                        <a href="{{ route('peminjam.bookings.cetak', $ub) }}" target="_blank" class="siruka-pill siruka-pill-emerald">
                                            Cetak Bukti
                                        </a>
                                    @elseif($ub->status === 'menunggu')
                                        <a href="{{ route('peminjam.bookings.edit', $ub) }}" class="siruka-pill siruka-pill-blue">
                                            Ubah
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center">
                    <p class="text-base font-bold text-slate-800">Belum ada jadwal peminjaman mendatang</p>
                    <p class="text-sm text-slate-500 mt-1.5 max-w-md mx-auto">Ajukan peminjaman ruangan pertama Anda untuk perkuliahan, rapat, atau kegiatan kemahasiswaan.</p>
                    <div class="mt-5">
                        <a href="{{ route('peminjam.bookings.create') }}" class="siruka-primary-button">
                            Buat Pengajuan Baru
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
