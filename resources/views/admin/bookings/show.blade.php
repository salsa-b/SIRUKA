@extends('layouts.admin')

@section('title', 'Tinjau Pengajuan Peminjaman')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('admin.bookings.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke Daftar Pengajuan</a>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">{{ $errors->first() }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Pengajuan Peminjaman #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</h1>
                <p class="text-xs text-slate-400">Diajukan pada {{ $booking->created_at->format('d M Y H:i') }}</p>
            </div>
            @if($booking->status === 'approved')
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Disetujui</span>
            @elseif($booking->status === 'rejected')
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">Ditolak</span>
            @else
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Pending</span>
            @endif
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500">Nama Peminjam</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->user->name }} ({{ $booking->user->email }})</dd>
            </div>
            <div>
                <dt class="text-slate-500">Ruangan Diminta</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->room->code }} - {{ $booking->room->name }} ({{ $booking->room->building }}, Lt. {{ $booking->room->floor }})</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tanggal Pinjam</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $booking->tanggal_pinjam->translatedFormat('l, d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Jam Penggunaan</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-slate-500">Keperluan Kegiatan</dt>
                <dd class="text-slate-800 mt-1 p-3 bg-slate-50 rounded-lg">{{ $booking->keperluan }}</dd>
            </div>

            @if($booking->status === 'rejected' && $booking->alasan_penolakan)
                <div class="sm:col-span-2">
                    <dt class="text-rose-600 font-medium">Alasan Penolakan</dt>
                    <dd class="text-rose-800 mt-1 p-3 bg-rose-50 border border-rose-200 rounded-lg">{{ $booking->alasan_penolakan }}</dd>
                </div>
            @endif
        </dl>

        @if($booking->status === 'pending')
            <div class="pt-4 border-t border-slate-200 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 rounded-lg bg-emerald-50/60 border border-emerald-200 flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-emerald-900">Setujui Pengajuan</h3>
                        <p class="text-xs text-emerald-700 mt-1">Peminjam akan dapat mencetak surat bukti resmi setelah pengajuan disetujui.</p>
                    </div>
                    <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="mt-4"
                          onsubmit="return confirm('Yakin ingin menyetujui pengajuan peminjaman ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700 transition">
                            Setujui (Approve)
                        </button>
                    </form>
                </div>

                <div class="p-4 rounded-lg bg-rose-50/60 border border-rose-200">
                    <h3 class="text-sm font-bold text-rose-900">Tolak Pengajuan</h3>
                    <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="mt-2 space-y-3"
                          onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">
                        @csrf
                        @method('PATCH')
                        <textarea name="alasan_penolakan" rows="2" required
                                  placeholder="Tuliskan alasan penolakan (wajib)..."
                                  class="w-full rounded-lg border border-rose-300 p-2 text-xs focus:border-rose-500 focus:ring-rose-500"></textarea>
                        <button type="submit" class="w-full py-2 px-4 bg-rose-600 text-white text-sm font-semibold rounded-lg hover:bg-rose-700 transition">
                            Tolak (Reject)
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection