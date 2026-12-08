@extends('layouts.admin')

@section('title', 'Laporan & Rekapitulasi Peminjaman')
@section('page_title', 'Laporan Peminjaman Ruangan')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Laporan &amp; Rekapitulasi</p>
            <h1 class="siruka-page-title">Laporan Peminjaman Ruangan</h1>
            <p class="siruka-page-subtitle">Analisis statistik peminjaman berdasarkan periode, ruangan, dan status untuk dicetak.</p>
        </div>
        <a href="{{ route('admin.reports.print', request()->all()) }}" target="_blank" class="siruka-primary-button self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak / Ekspor Laporan
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="siruka-label">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="siruka-field">
            </div>

            <div>
                <label class="siruka-label">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="siruka-field">
            </div>

            <div>
                <label class="siruka-label">Ruangan</label>
                <select name="room_id" class="siruka-field">
                    <option value="">Semua Ruangan</option>
                    @foreach($rooms as $r)
                        <option value="{{ $r->id }}" @selected((string) $roomId === (string) $r->id)>{{ $r->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="siruka-label">Status</label>
                <select name="status" class="siruka-field">
                    <option value="">Semua Status</option>
                    <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                    <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                    <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                    <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">Tampilkan</button>
                @if(request()->hasAny(['start_date', 'end_date', 'room_id', 'status', 'search']))
                    <a href="{{ route('admin.reports.index') }}" class="siruka-secondary-button">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <article class="admin-stat-card">
            <p>Total Pengajuan</p>
            <strong class="text-blue-700">{{ $totalInPeriod }}</strong>
            <span>Periode terpilih</span>
        </article>

        <article class="admin-stat-card">
            <p>Disetujui</p>
            <strong class="text-emerald-600">{{ $disetujuiCount }}</strong>
            <span class="tabular-nums">{{ $approvalRate }}% approval rate</span>
        </article>

        <article class="admin-stat-card">
            <p>Menunggu</p>
            <strong class="text-amber-600">{{ $menungguCount }}</strong>
            <span>Belum diproses</span>
        </article>

        <article class="admin-stat-card">
            <p>Ditolak</p>
            <strong class="text-rose-600">{{ $ditolakCount }}</strong>
            <span class="tabular-nums">{{ $dibatalkanCount }} dibatalkan</span>
        </article>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Rekapitulasi Peminjaman</h2>
                <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $bookings->total() }} data ditemukan</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold">
                Periode: {{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMM Y') }} &mdash; {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMM Y') }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-3.5">ID &amp; Tanggal</th>
                        <th class="px-4 py-3.5">Peminjam</th>
                        <th class="px-4 py-3.5">Ruangan</th>
                        <th class="px-4 py-3.5">Waktu</th>
                        <th class="px-4 py-3.5">Keperluan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($bookings as $b)
                        <tr class="transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-semibold text-slate-500 tabular-nums">#BK-{{ str_pad($b->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div class="text-xs font-semibold text-slate-800 mt-1">{{ \Carbon\Carbon::parse($b->tanggal)->isoFormat('D MMM Y') }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-900 leading-snug">{{ $b->user->name }}</div>
                                <div class="text-xs text-slate-500 mt-1 tabular-nums">NIM: {{ $b->user->nim_nip ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-900 leading-snug">{{ $b->room->nama }}</div>
                                <div class="text-xs text-slate-500 mt-1">{{ $b->room->gedung }} &bull; Lt. {{ $b->room->lantai }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-xs font-semibold text-blue-700 tabular-nums">{{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }} WIB</span>
                            </td>
                            <td class="px-4 py-4 text-slate-600 max-w-xs">
                                <p class="text-xs leading-relaxed line-clamp-2" title="{{ $b->keperluan }}">{{ $b->keperluan }}</p>
                                <span class="text-xs text-slate-500 mt-1 block tabular-nums">{{ $b->jumlah_peserta }} peserta</span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $b->status_badge_class }}">
                                    {{ $b->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <div class="room-actions">
                                    <a href="{{ route('admin.bookings.show', $b) }}" class="siruka-pill siruka-pill-slate">Detail</a>
                                    @if($b->status === 'disetujui')
                                        <a href="{{ route('admin.bookings.cetak', $b) }}" target="_blank" class="siruka-pill siruka-pill-emerald">Cetak</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                                <p class="font-semibold text-slate-700">Tidak ada riwayat peminjaman pada filter ini</p>
                                <p class="text-xs text-slate-500 mt-1">Coba sesuaikan rentang tanggal atau kriteria filter Anda.</p>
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
