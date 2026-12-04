@extends('layouts.peminjam')

@section('title', 'Ajukan Peminjaman Ruangan')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('peminjam.bookings.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke Daftar Peminjaman</a>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Form Pengajuan Peminjaman Ruangan</h1>
        <p class="text-sm text-slate-500">Sistem otomatis memeriksa bentrok dengan jadwal kuliah dan peminjaman lain.</p>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <p class="font-semibold mb-1">Pengajuan gagal diproses:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peminjam.bookings.store') }}" method="POST" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
        @csrf

        <div>
            <label for="room_id" class="block text-sm font-medium text-slate-700 mb-1">Pilih Ruangan</label>
            <select name="room_id" id="room_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                <option value="">-- Pilih Ruangan --</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ (old('room_id', $selectedRoomId) == $room->id) ? 'selected' : '' }}>
                        {{ $room->code }} - {{ $room->name }} (Kapasitas: {{ $room->capacity }} orang | {{ $room->building }} Lt. {{ $room->floor }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="tanggal_pinjam" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Peminjaman</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                   min="{{ date('Y-m-d') }}"
                   value="{{ old('tanggal_pinjam') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="jam_mulai" class="block text-sm font-medium text-slate-700 mb-1">Jam Mulai</label>
                <input type="time" name="jam_mulai" id="jam_mulai"
                       value="{{ old('jam_mulai') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>
            <div>
                <label for="jam_selesai" class="block text-sm font-medium text-slate-700 mb-1">Jam Selesai</label>
                <input type="time" name="jam_selesai" id="jam_selesai"
                       value="{{ old('jam_selesai') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>
        </div>

        <div>
            <label for="keperluan" class="block text-sm font-medium text-slate-700 mb-1">Keperluan / Nama Kegiatan</label>
            <textarea name="keperluan" id="keperluan" rows="4" required
                      placeholder="Contoh: Rapat Koordinasi Himpunan Mahasiswa Ilmu Komputer"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2.5 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('keperluan') }}</textarea>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('peminjam.bookings.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>
@endsection