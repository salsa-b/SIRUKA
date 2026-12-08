@extends('layouts.peminjam')

@section('title', 'Katalog Ruangan')

@section('content')
<div class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Eksplorasi Sarana</p>
            <h1 class="siruka-page-title">Katalog Ruangan Kampus</h1>
            <p class="siruka-page-subtitle">Temukan ruangan yang sesuai, periksa ketersediaan jam kosong, dan ajukan peminjaman secara mandiri.</p>
        </div>
        <a href="{{ route('peminjam.bookings.create') }}" class="siruka-primary-button self-start sm:self-auto">
            + Formulir Peminjaman
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <form action="{{ route('peminjam.rooms.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="siruka-label">Cari Nama / Kode</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: GIK, Lab RPL..." class="siruka-field">
            </div>

            <div>
                <label class="siruka-label">Gedung</label>
                <select name="gedung" class="siruka-field">
                    <option value="">Semua Gedung</option>
                    @foreach($buildings as $b)
                        <option value="{{ $b }}" @selected(request('gedung') == $b)>{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="siruka-label">Min. Kapasitas</label>
                <input type="number" name="min_kapasitas" value="{{ request('min_kapasitas') }}" placeholder="Min. peserta" min="1" class="siruka-field">
            </div>

            <div>
                <label class="siruka-label">Fasilitas</label>
                <select name="facility_id" class="siruka-field">
                    <option value="">Semua Fasilitas</option>
                    @foreach($facilities as $f)
                        <option value="{{ $f->id }}" @selected(request('facility_id') == $f->id)>{{ $f->nama_fasilitas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">
                    Terapkan
                </button>
                @if(request()->hasAny(['search', 'gedung', 'min_kapasitas', 'facility_id']))
                    <a href="{{ route('peminjam.rooms.index') }}" class="siruka-secondary-button">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($rooms as $room)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md hover:border-blue-200 transition-all duration-300 flex flex-col group">
                <div class="relative h-48 bg-slate-100 overflow-hidden">
                    <img src="{{ $room->foto_url }}" alt="{{ $room->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-3 right-3">
                        @if($room->status === 'tersedia')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500 text-white shadow-sm">
                                Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-600 text-white shadow-sm">
                                Maintenance
                            </span>
                        @endif
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-900/80 text-white backdrop-blur-sm tabular-nums">
                            {{ $room->kode }}
                        </span>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 font-medium">
                            <span class="truncate">{{ $room->gedung }} &bull; Lt. {{ $room->lantai }}</span>
                            <span class="inline-flex items-center text-blue-700 font-semibold whitespace-nowrap tabular-nums">
                                {{ $room->kapasitas }} Orang
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition-colors leading-snug line-clamp-1">
                            {{ $room->nama }}
                        </h3>

                        <p class="text-sm text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $room->deskripsi ?? 'Ruangan kampus siap pakai untuk kegiatan perkuliahan, seminar, atau diskusi.' }}
                        </p>

                        <div class="pt-1 flex flex-wrap gap-1.5">
                            @forelse($room->facilities->take(3) as $fac)
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-medium border border-blue-100">
                                    {{ $fac->nama_fasilitas }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Fasilitas standar</span>
                            @endforelse
                            @if($room->facilities->count() > 3)
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200">
                                    +{{ $room->facilities->count() - 3 }} lainnya
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <a href="{{ route('peminjam.rooms.show', $room) }}" class="text-xs font-semibold text-slate-600 hover:text-blue-700 inline-flex items-center transition-colors">
                            Cek Jadwal &rarr;
                        </a>

                        @if($room->status === 'tersedia')
                            <a href="{{ route('peminjam.bookings.create', ['room_id' => $room->id]) }}" class="siruka-pill bg-blue-600 text-white border border-blue-600 hover:bg-blue-700">
                                Booking Ruangan
                            </a>
                        @else
                            <span class="siruka-pill bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed">
                                Tidak Tersedia
                            </span>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200">
                <p class="text-base font-bold text-slate-800">Tidak ada ruangan yang cocok dengan filter</p>
                <p class="text-sm text-slate-500 mt-1.5">Coba ubah kata kunci pencarian atau reset filter Anda.</p>
                <div class="mt-5">
                    <a href="{{ route('peminjam.rooms.index') }}" class="siruka-primary-button">Reset Filter</a>
                </div>
            </div>
        @endforelse
    </div>

    @if($rooms->hasPages())
        <div class="pt-2">
            {{ $rooms->links() }}
        </div>
    @endif
</div>
@endsection
