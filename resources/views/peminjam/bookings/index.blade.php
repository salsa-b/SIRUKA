@extends('layouts.peminjam')

@section('title', 'Riwayat Peminjaman Saya')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Peminjaman Ruangan Saya</h1>
            <p class="text-sm text-slate-500">Pantau status pengajuan dan cetak surat bukti peminjaman yang disetujui.</p>
        </div>
        <a href="{{ route('peminjam.bookings.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
            + Ajukan Peminjaman Baru
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">No</th>
                        <th class="px-6 py-3 text-left font-medium">Ruangan</th>
                        <th class="px-6 py-3 text-left font-medium">Tanggal & Jam</th>
                        <th class="px-6 py-3 text-left font-medium">Keperluan</th>
                        <th class="px-6 py-3 text-left font-medium">Status</th>
                        <th class="px-6 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($bookings as $index => $booking)
                        <tr>
                            <td class="px-6 py-4 text-slate-500">{{ $bookings->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $booking->room->nama_ruangan }}</td>
                            <td class="px-6 py-4 text-slate-600">
                                <div>{{ $booking->tanggal_pinjam->format('d/m/Y') }}</div>
                                <div class="text-xs text-slate-400">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs truncate">{{ $booking->keperluan }}</td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'approved')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Disetujui</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('peminjam.bookings.show', $booking) }}" class="text-indigo-600 hover:underline font-medium">Detail</a>
                                @if($booking->status === 'approved')
                                    <a href="{{ route('peminjam.bookings.cetak', $booking) }}" target="_blank"
                                       class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-md hover:bg-emerald-700">
                                        Cetak Bukti
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">Anda belum memiliki pengajuan peminjaman ruangan.</td>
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