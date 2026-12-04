@extends('layouts.app')

@section('title', 'SIRUKA — Sistem Informasi Peminjaman Ruangan')

@section('content')
<section class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-500/20 text-indigo-200 border border-indigo-400/30 mb-5">
                Layanan Peminjaman Ruangan Terpadu
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Pinjam Ruangan Lebih Tertib & Transparan dengan <span class="text-indigo-400">SIRUKA</span>
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-300 leading-relaxed">
                Kelola jadwal penggunaan ruangan, cek ketersediaan fasilitas, dan ajukan peminjaman secara terstruktur dengan hak akses berbasis peran Admin dan Peminjam.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white font-semibold text-sm transition">
                            Buka Panel Admin
                        </a>
                    @else
                        <a href="{{ route('peminjam.profile.edit') }}" class="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white font-semibold text-sm transition">
                            Kelola Profil Peminjam
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white font-semibold text-sm transition">
                        Mulai Daftar Akun
                    </a>
                    <a href="{{ route('login') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/15 transition">
                        Masuk ke Sistem
                    </a>
                @endauth
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-4">
            <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                <div class="text-xs uppercase tracking-wider text-indigo-300">Akun Terdaftar</div>
                <div class="mt-1 text-3xl font-bold">{{ $stats['users'] }}</div>
                <p class="mt-1 text-xs text-slate-400">Pengguna aktif dengan peran Admin & Peminjam</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                <div class="text-xs uppercase tracking-wider text-indigo-300">Master Ruangan</div>
                <div class="mt-1 text-3xl font-bold">{{ $stats['rooms'] }}</div>
                <p class="mt-1 text-xs text-slate-400">Ruangan siap dipantau jadwal & fasilitasnya</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                <div class="text-xs uppercase tracking-wider text-indigo-300">Pengajuan Peminjaman</div>
                <div class="mt-1 text-3xl font-bold">{{ $stats['bookings'] }}</div>
                <p class="mt-1 text-xs text-slate-400">Tercatat terpusat di basis data aplikasi</p>
            </div>
        </div>
    </div>
</section>

<section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-2xl">
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Alur & Fitur Utama</h2>
        <p class="mt-2 text-slate-600 text-sm sm:text-base">
            Dirancang modular agar tiap peran bekerja sesuai batas tanggung jawabnya.
        </p>
    </div>

    <div class="mt-8 grid md:grid-cols-3 gap-6">
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold text-lg text-slate-900">Autentikasi & Multi-Role</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                Registrasi mandiri otomatis menetapkan peran Peminjam, sementara Admin mengelola akun dan hak akses sistem.
            </p>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold text-lg text-slate-900">Informasi Ruangan & Fasilitas</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                Menyajikan daftar ruangan, kapasitas, fasilitas pendukung, serta jadwal rutin secara terstruktur.
            </p>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold text-lg text-slate-900">Peminjaman & Pelaporan</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                Pengajuan peminjaman dengan pengecekan bentrok jadwal, persetujuan admin, bukti peminjaman, dan rekap laporan.
            </p>
        </div>
    </div>
</section>

<section id="ruangan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar Ruangan</h2>
                <p class="text-sm text-slate-500">Cuplikan data ruangan yang tersedia di sistem.</p>
            </div>
        </div>

        @if ($rooms->isEmpty())
            <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                Data ruangan belum tersedia atau sedang dikelola pada modul master ruangan.
            </div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($rooms as $room)
                    <div class="rounded-xl border border-slate-200 p-4 bg-slate-50/60">
                        <div class="font-semibold text-slate-900">{{ $room->name ?? $room->nama ?? 'Ruangan' }}</div>
                        <div class="mt-1 text-xs text-slate-500">
                            Kapasitas: {{ $room->capacity ?? $room->kapasitas ?? '-' }} orang
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection