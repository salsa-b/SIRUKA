@extends('layouts.admin')

@section('title', 'Tolak Pengajuan Booking')
@section('page_title', 'Tolak Pengajuan Booking')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Daftar Booking
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 bg-rose-50/60 border-b border-rose-100 flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <h1 class="text-base font-bold text-slate-900">Formulir Penolakan Peminjaman</h1>
                <p class="text-xs text-slate-500 mt-0.5">Isi alasan penolakan secara jelas untuk disampaikan kepada peminjam.</p>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-200 text-xs text-slate-700 space-y-2">
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Peminjam</span>
                <span class="font-semibold text-slate-900 text-right">{{ $booking->user->name }} (NIM: {{ $booking->user->nim_nip ?? '-' }})</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Ruangan</span>
                <span class="font-semibold text-slate-900 text-right">{{ $booking->room->nama }} &bull; {{ $booking->room->gedung }} (Lt. {{ $booking->room->lantai }})</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Jadwal</span>
                <span class="font-semibold text-blue-700 text-right tabular-nums">{{ \Carbon\Carbon::parse($booking->tanggal)->isoFormat('dddd, D MMMM Y') }} ({{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB)</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Keperluan</span>
                <span class="font-medium text-slate-800 text-right max-w-xs">{{ $booking->keperluan }}</span>
            </div>
        </div>

        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="p-6 space-y-5">
            @csrf

            <div>
                <label for="alasan_penolakan" class="siruka-label">
                    Alasan Penolakan <span class="text-rose-500">*</span>
                </label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="5" required
                    placeholder="Contoh: Jadwal bertabrakan dengan agenda resmi jurusan, atau ruangan sedang dipersiapkan untuk ujian..."
                    class="siruka-field">{{ old('alasan_penolakan') }}</textarea>
                <p class="text-xs text-slate-500 mt-1.5">Alasan ini akan langsung tampil pada riwayat peminjaman mahasiswa bersangkutan.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.bookings.index') }}" class="siruka-secondary-button">
                    Batal
                </a>
                <button type="submit" class="siruka-btn-rose">
                    Konfirmasi Tolak Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
