@extends('layouts.admin')

@section('title', 'Kelola Booking Ruangan')
@section('page_title', 'Kelola Pengajuan Booking')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Transaksi Peminjaman</p>
            <h1 class="siruka-page-title">Kelola Pengajuan Booking</h1>
            <p class="siruka-page-subtitle">Pantau, setujui, tolak, atau kelola seluruh permohonan peminjaman ruangan kampus.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="siruka-label">Cari Peminjam / Ruangan / Keperluan</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..." class="siruka-field">
            </div>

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
                <label class="siruka-label">Tanggal Booking</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="siruka-field">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'tanggal', 'room_id']))
                    <a href="{{ route('admin.bookings.index') }}" class="siruka-secondary-button">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Pengajuan Booking</h2>
                <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $bookings->total() }} transaksi ditemukan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-4">Peminjam</th>
                        <th class="px-4 py-4">Ruangan</th>
                        <th class="px-4 py-4">Tanggal &amp; Waktu</th>
                        <th class="px-4 py-4">Peserta</th>
                        <th class="px-4 py-4">Keperluan</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($bookings as $b)
                        <tr class="transition-colors">
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-900">{{ $b->user->name }}</div>
                                <div class="text-xs text-slate-500 tabular-nums">
                                    {{ $b->user->nim_nip ?? $b->user->email }}
                                    @if($b->user->no_hp)
                                        &bull; {{ $b->user->no_hp }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-900">{{ $b->room->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $b->room->gedung }} &bull; Lt. {{ $b->room->lantai }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($b->tanggal)->isoFormat('D MMM Y') }}</div>
                                <div class="text-xs font-semibold text-blue-600 tabular-nums">{{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }} WIB</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 tabular-nums">
                                    {{ $b->jumlah_peserta }} / {{ $b->room->kapasitas }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-slate-600 max-w-xs">
                                <p class="text-xs line-clamp-2" title="{{ $b->keperluan }}">{{ $b->keperluan }}</p>
                                @if($b->status === 'ditolak' && $b->alasan_penolakan)
                                    <details class="mt-1">
                                        <summary class="text-[11px] font-semibold text-rose-600 hover:underline cursor-pointer">
                                            Lihat Alasan Ditolak
                                        </summary>
                                        <div class="mt-1 p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
                                            {{ $b->alasan_penolakan }}
                                        </div>
                                    </details>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $b->status_badge_class }}">
                                    {{ $b->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <div class="room-actions">
                                    <a href="{{ route('admin.bookings.show', $b) }}" class="siruka-pill siruka-pill-slate" title="Lihat Rincian Lengkap">
                                        Detail
                                    </a>

                                    @if($b->status === 'disetujui')
                                        <a href="{{ route('admin.bookings.cetak', $b) }}" target="_blank" class="siruka-pill siruka-pill-emerald" title="Cetak Surat Izin Peminjaman">
                                            Cetak
                                        </a>
                                    @endif

                                    @if($b->status === 'menunggu')
                                        <form action="{{ route('admin.bookings.approve', $b) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="siruka-btn-emerald" title="Setujui Booking">
                                                Setujui
                                            </button>
                                        </form>

                                        <a href="{{ route('admin.bookings.reject_form', $b) }}" class="siruka-pill siruka-pill-rose" title="Tolak dengan Alasan">
                                            Tolak
                                        </a>
                                    @endif

                                    <form action="{{ route('admin.bookings.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus riwayat booking ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="siruka-pill siruka-pill-rose" title="Hapus Data Booking">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                <p class="text-sm font-semibold text-slate-700">Tidak ada data pengajuan booking</p>
                                <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kriteria filter status atau tanggal.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="px-4 py-4 border-t border-slate-200">
                {{ $bookings->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
