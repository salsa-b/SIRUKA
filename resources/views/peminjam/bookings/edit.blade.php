@extends('layouts.peminjam')

@section('title', 'Ubah Pengajuan Booking')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('peminjam.bookings.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Riwayat Booking
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 sm:px-8 py-6 border-b border-slate-200 bg-slate-50/60">
            <p class="siruka-page-eyebrow">Edit Pengajuan</p>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight mt-1">Ubah Pengajuan Peminjaman</h1>
            <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">Perbarui ruangan, tanggal, jam, atau keperluan sebelum diproses oleh Administrator.</p>
        </div>

        <form action="{{ route('peminjam.bookings.update', $booking) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="room_id" class="siruka-label">
                    Pilih Ruangan Kampus <span class="text-rose-500">*</span>
                </label>
                <select id="room_id" name="room_id" required class="siruka-field">
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id', $booking->room_id) == $room->id)>
                            {{ $room->nama }} &bull; {{ $room->gedung }} (Lt. {{ $room->lantai }}) &mdash; Kapasitas {{ $room->kapasitas }} Org
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tanggal" class="siruka-label">
                    Tanggal Peminjaman <span class="text-rose-500">*</span>
                </label>
                <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $booking->tanggal->toDateString()) }}"
                    min="{{ \Carbon\Carbon::today()->toDateString() }}" required class="siruka-field">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="jam_mulai" class="siruka-label">
                        Jam Mulai (WIB) <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', substr($booking->jam_mulai, 0, 5)) }}" required class="siruka-field">
                </div>

                <div>
                    <label for="jam_selesai" class="siruka-label">
                        Jam Selesai (WIB) <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', substr($booking->jam_selesai, 0, 5)) }}" required class="siruka-field">
                </div>
            </div>

            <div>
                <label for="jumlah_peserta" class="siruka-label">
                    Jumlah Peserta <span class="text-rose-500">*</span>
                </label>
                <input type="number" id="jumlah_peserta" name="jumlah_peserta" value="{{ old('jumlah_peserta', $booking->jumlah_peserta) }}" min="1" required class="siruka-field">
            </div>

            <div>
                <label for="keperluan" class="siruka-label">
                    Keperluan / Agenda Peminjaman <span class="text-rose-500">*</span>
                </label>
                <textarea id="keperluan" name="keperluan" rows="4" required class="siruka-field">{{ old('keperluan', $booking->keperluan) }}</textarea>
            </div>

            <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('peminjam.bookings.index') }}" class="siruka-secondary-button">Batal</a>
                <button type="submit" class="siruka-primary-button">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
