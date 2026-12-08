@extends('layouts.peminjam')

@section('title', 'Ajukan Peminjaman Ruangan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('peminjam.bookings.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Riwayat Booking
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 sm:px-8 py-6 border-b border-slate-200 bg-slate-50/60">
            <p class="siruka-page-eyebrow">Pengajuan Baru</p>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight mt-1">Formulir Pengajuan Peminjaman Ruangan</h1>
            <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">Pastikan jam selesai lebih besar dari jam mulai dan jumlah peserta tidak melebihi kapasitas ruangan.</p>
        </div>

        <form action="{{ route('peminjam.bookings.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div>
                <label for="room_id" class="siruka-label">
                    Pilih Ruangan Kampus <span class="text-rose-500">*</span>
                </label>
                <select id="room_id" name="room_id" required class="siruka-field">
                    <option value="" disabled @selected(! old('room_id', $selectedRoomId))>-- Pilih Ruangan yang Tersedia --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id', $selectedRoomId) == $room->id)>
                            {{ $room->nama }} &bull; {{ $room->gedung }} (Lt. {{ $room->lantai }}) &mdash; Kapasitas {{ $room->kapasitas }} Org
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-2">
                    Ingin melihat jadwal ruangan terlebih dahulu? <a href="{{ route('peminjam.rooms.index') }}" class="text-blue-600 font-semibold hover:underline" target="_blank">Lihat Katalog Ruangan &rarr;</a>
                </p>
            </div>

            <div>
                <label for="tanggal" class="siruka-label">
                    Tanggal Peminjaman <span class="text-rose-500">*</span>
                </label>
                <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', request('tanggal', \Carbon\Carbon::today()->toDateString())) }}"
                    min="{{ \Carbon\Carbon::today()->toDateString() }}" required class="siruka-field">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="jam_mulai" class="siruka-label">
                        Jam Mulai (WIB) <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', '08:00') }}" required class="siruka-field">
                </div>

                <div>
                    <label for="jam_selesai" class="siruka-label">
                        Jam Selesai (WIB) <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', '10:00') }}" required class="siruka-field">
                </div>
            </div>

            <div>
                <label for="jumlah_peserta" class="siruka-label">
                    Estimasi Jumlah Peserta <span class="text-rose-500">*</span>
                </label>
                <input type="number" id="jumlah_peserta" name="jumlah_peserta" value="{{ old('jumlah_peserta', 1) }}" min="1" required
                    placeholder="Contoh: 30" class="siruka-field">
                <p class="text-xs text-slate-500 mt-1.5">Jumlah peserta tidak boleh melebihi kapasitas maksimal ruangan yang dipilih.</p>
            </div>

            <div>
                <label for="keperluan" class="siruka-label">
                    Keperluan / Agenda Peminjaman <span class="text-rose-500">*</span>
                </label>
                <textarea id="keperluan" name="keperluan" rows="4" required
                    placeholder="Contoh: Kuliah Pengganti Jaringan Komputer, Rapat Kerja Himpunan, Seminar..."
                    class="siruka-field">{{ old('keperluan') }}</textarea>
            </div>

            <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('peminjam.bookings.index') }}" class="siruka-secondary-button">Batal</a>
                <button type="submit" class="siruka-primary-button">Kirim Pengajuan Peminjaman</button>
            </div>
        </form>
    </div>
</div>
@endsection
