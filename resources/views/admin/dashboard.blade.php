@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin SIRUKA</h1>
        <p class="text-sm text-slate-500">Ringkasan operasional ruangan dan permohonan peminjaman masuk.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Total Ruangan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total_rooms'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Peminjam</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Total Transaksi</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">{{ $stats['total_bookings'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-amber-600 uppercase">Perlu Persetujuan</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending_bookings'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-emerald-600 uppercase">Disetujui</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['approved_bookings'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-rose-600 uppercase">Ditolak</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">{{ $stats['rejected_bookings'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-800">Pengajuan Menunggu Persetujuan</h2>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="text-sm font-medium text-indigo-600 hover:underline">Kelola Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Peminjam</th>
                        <th class="px-6 py-3 text-left font-medium">Ruangan</th>
                        <th class="px-6 py-3 text-left font-medium">Jadwal</th>
                        <th class="px-6 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($pendingList as $item)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $item->user->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $item->room->nama_ruangan }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $item->tanggal_pinjam->format('d M Y') }} ({{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }})</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.bookings.show', $item) }}" class="text-indigo-600 font-medium hover:underline">Tinjau</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">Tidak ada pengajuan baru yang menunggu persetujuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection