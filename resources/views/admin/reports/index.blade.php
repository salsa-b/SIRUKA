@extends('layouts.admin')

@section('title', 'Laporan Rekap Peminjaman')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Laporan Rekapitulasi Peminjaman</h1>
            <p class="text-sm text-slate-500">Filter riwayat transaksi peminjaman berdasarkan rentang tanggal dan cetak laporan.</p>
        </div>

        <a href="{{ route('admin.reports.print', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}"
           target="_blank"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 transition">
            Cetak Laporan (Print)
        </a>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}"
          class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
        <div>
            <label for="start_date" class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="end_date" class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="status" class="block text-xs font-medium text-slate-600 mb-1">Status</label>
            <select name="status" id="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">
                Terapkan Filter
            </button>
        </div>
    </form>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <span class="text-xs text-slate-500">Total Data</span>
            <p class="text-xl font-bold text-slate-900 mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <span class="text-xs text-emerald-600">Disetujui</span>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ $summary['approved'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <span class="text-xs text-amber-600">Pending</span>
            <p class="text-xl font-bold text-amber-600 mt-1">{{ $summary['pending'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <span class="text-xs text-rose-600">Ditolak</span>
            <p class="text-xl font-bold text-rose-600 mt-1">{{ $summary['rejected'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">No</th>
                        <th class="px-6 py-3 text-left font-medium">Tanggal</th>
                        <th class="px-6 py-3 text-left font-medium">Waktu</th>
                        <th class="px-6 py-3 text-left font-medium">Ruangan</th>
                        <th class="px-6 py-3 text-left font-medium">Peminjam</th>
                        <th class="px-6 py-3 text-left font-medium">Keperluan</th>
                        <th class="px-6 py-3 text-left font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($bookings as $index => $booking)
                        <tr>
                            <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-slate-900">{{ $booking->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $booking->room->name }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $booking->user->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $booking->keperluan }}</td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'approved')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Disetujui</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">Tidak ada data transaksi pada rentang tanggal yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection