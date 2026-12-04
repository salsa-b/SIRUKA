@extends('layouts.admin')

@section('title', 'Kelola Peminjaman Ruangan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Pengajuan Peminjaman</h1>
            <p class="text-sm text-slate-500">Verifikasi, setujui, atau tolak pengajuan peminjaman ruangan dari pengguna.</p>
        </div>

        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('admin.bookings.index') }}"
               class="px-3 py-2 rounded-lg border {{ !$status ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300' }}">Semua</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}"
               class="px-3 py-2 rounded-lg border {{ $status === 'pending' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-slate-600 border-slate-300' }}">Pending</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'approved']) }}"
               class="px-3 py-2 rounded-lg border {{ $status === 'approved' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-300' }}">Disetujui</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'rejected']) }}"
               class="px-3 py-2 rounded-lg border {{ $status === 'rejected' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-600 border-slate-300' }}">Ditolak</a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">{{ $errors->first() }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Peminjam</th>
                        <th class="px-6 py-3 text-left font-medium">Ruangan</th>
                        <th class="px-6 py-3 text-left font-medium">Tanggal & Waktu</th>
                        <th class="px-6 py-3 text-left font-medium">Status</th>
                        <th class="px-6 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $booking->user->name }}</div>
                                <div class="text-xs text-slate-400">{{ $booking->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $booking->room->nama_ruangan }}</td>
                            <td class="px-6 py-4 text-slate-600">
                                <div>{{ $booking->tanggal_pinjam->format('d/m/Y') }}</div>
                                <div class="text-xs text-slate-400">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</div>
                            </td>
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
                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                   class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700">
                                    Detail / Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">Data pengajuan peminjaman tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection