@extends('layouts.peminjam')

@section('title', 'Detail Pengajuan Booking #' . str_pad($booking->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('peminjam.bookings.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Riwayat Booking
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($booking->status === 'disetujui')
                <a href="{{ route('peminjam.bookings.cetak', $booking) }}" target="_blank" class="siruka-primary-button">
                    Cetak Surat Bukti Izin
                </a>
            @elseif($booking->status === 'menunggu')
                <a href="{{ route('peminjam.bookings.edit', $booking) }}" class="siruka-pill siruka-pill-blue px-4 py-2">
                    Ubah Pengajuan
                </a>
                <form action="{{ route('peminjam.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan booking ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="siruka-pill siruka-pill-rose px-4 py-2">
                        Batalkan Pengajuan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="space-y-2">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $booking->status_badge_class }}">
                    {{ $booking->status_label }}
                </span>
                <span class="text-xs text-slate-400 font-semibold tabular-nums">#BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $booking->room->nama }}</h1>
            <p class="text-xs text-slate-500">Diajukan pada {{ \Carbon\Carbon::parse($booking->created_at)->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB</p>
        </div>

        <div class="text-left sm:text-right bg-slate-50 sm:bg-transparent p-4 sm:p-0 rounded-xl space-y-1">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Jadwal Penggunaan</p>
            <p class="text-base font-bold text-blue-700">{{ \Carbon\Carbon::parse($booking->tanggal)->isoFormat('dddd, D MMMM Y') }}</p>
            <p class="text-sm font-semibold text-slate-800 tabular-nums">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</p>
        </div>
    </div>

    @if($booking->status === 'ditolak' && $booking->alasan_penolakan)
        <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 space-y-1.5 shadow-sm">
            <h4 class="font-bold text-sm">Catatan Penolakan oleh Administrator</h4>
            <p class="text-sm text-rose-800 leading-relaxed">{{ $booking->alasan_penolakan }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-sm space-y-5">
                <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Keperluan &amp; Agenda Acara</h2>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 text-sm text-slate-800 leading-relaxed font-medium">
                    "{{ $booking->keperluan }}"
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Estimasi Peserta</span>
                        <p class="text-base font-bold text-slate-900 tabular-nums">{{ $booking->jumlah_peserta }} Orang</p>
                        <span class="text-xs text-slate-500 tabular-nums">Maks. Kapasitas: {{ $booking->room->kapasitas }} org</span>
                    </div>

                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Status Ruangan</span>
                        <p class="text-base font-bold text-slate-900 capitalize">{{ $booking->room->status }}</p>
                        <span class="text-xs text-slate-500">{{ $booking->room->gedung }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="h-44 bg-slate-100 relative">
                    <img src="{{ $booking->room->foto_url }}" alt="{{ $booking->room->nama }}" class="w-full h-full object-cover">
                    <div class="absolute bottom-3 left-4">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-900/80 text-white backdrop-blur-sm tabular-nums">
                            {{ $booking->room->kode }}
                        </span>
                    </div>
                </div>

                <div class="p-6 sm:p-7 space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ $booking->room->nama }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $booking->room->gedung }} &bull; Lantai {{ $booking->room->lantai }}</p>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $booking->room->deskripsi ?? 'Ruangan perkuliahan dan kegiatan mahasiswa.' }}</p>

                    <div class="pt-4 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-2.5">Fasilitas Ruangan</span>
                        <div class="flex flex-wrap gap-2">
                            @forelse($booking->room->facilities as $f)
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-medium border border-blue-100">
                                    ✓ {{ $f->nama_fasilitas }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Fasilitas standar</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
                <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Identitas Pemohon</h2>

                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center font-bold text-blue-700 text-sm flex-shrink-0">
                        {{ substr($booking->user->name, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-sm text-slate-900 truncate">{{ $booking->user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $booking->user->role_label }}</p>
                    </div>
                </div>

                <div class="space-y-3.5 text-xs">
                    <div>
                        <span class="text-slate-500 font-medium">NIM / NIP</span>
                        <p class="font-semibold text-slate-800 mt-1 tabular-nums">{{ $booking->user->nim_nip ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 font-medium">Email Kampus</span>
                        <p class="font-semibold text-slate-800 mt-1">{{ $booking->user->email }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 font-medium">No. WhatsApp / HP</span>
                        <p class="font-semibold text-slate-800 mt-1 tabular-nums">{{ $booking->user->no_hp ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="siruka-auth-brand text-white rounded-2xl p-6 shadow-sm space-y-2.5">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-100">Informasi Verifikasi</p>
                <p class="text-xs text-blue-100 leading-relaxed">
                    Pengajuan peminjaman ruangan diverifikasi langsung oleh Administrator Jurusan Ilmu Komputer. Setelah disetujui, harap mencetak surat bukti persetujuan saat menggunakan ruangan.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
