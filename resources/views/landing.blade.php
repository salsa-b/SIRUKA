@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<section class="landing-hero relative flex items-center overflow-hidden">
    <div class="landing-hero__media absolute inset-0 z-0">
        <img
            src="{{ asset('images/gedung-ilkom.png') }}"
            alt="Gedung Ilmu Komputer FMIPA Universitas Lampung"
            class="w-full h-full object-cover"
        >
        <div class="landing-hero__overlay absolute inset-0"></div>
    </div>

    <div class="landing-hero__content relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="max-w-3xl">
            <div class="flex items-center space-x-4 mb-8">
                <img
                    src="{{ asset('images/logo-unila-transparent.png') }}"
                    alt="Logo Universitas Lampung"
                    class="unila-logo-image h-16 w-16 drop-shadow-lg"
                >
                <div>
                    <div class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-white text-xs font-semibold tracking-wide uppercase">
                        FMIPA &mdash; Jurusan Ilmu Komputer
                    </div>
                    <p class="text-blue-100 text-xs mt-1.5 font-medium">Universitas Lampung</p>
                </div>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight drop-shadow-md">
                SIRUKA
                <span class="landing-hero__subtitle block text-2xl sm:text-3xl lg:text-4xl font-bold mt-2">
                    Sistem Booking Ruangan Kampus
                </span>
            </h1>

            <p class="landing-hero__description mt-6 text-base sm:text-lg leading-relaxed max-w-2xl">
                Platform peminjaman ruangan digital untuk laboratorium, ruang seminar, dan ruang kuliah
                Jurusan Ilmu Komputer FMIPA Unila &mdash; cepat, transparan, dan bebas bentrok jadwal.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center justify-center px-7 py-3.5 text-sm font-semibold rounded-xl text-blue-900 bg-white hover:bg-blue-50 shadow-lg transition-all">
                            Panel Admin &rarr;
                        </a>
                    @else
                        <a href="{{ route('peminjam.bookings.create') }}"
                           class="inline-flex items-center justify-center px-7 py-3.5 text-sm font-semibold rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-lg transition-all">
                            Ajukan Peminjaman &rarr;
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center px-7 py-3.5 text-sm font-semibold rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-lg transition-all">
                        Daftar Peminjam Baru &rarr;
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center px-7 py-3.5 text-sm font-semibold rounded-xl text-white bg-white/15 hover:bg-white/25 border border-white/30 backdrop-blur-sm transition-all">
                        Masuk ke Akun
                    </a>
                @endauth
                <a href="#ruangan"
                   class="landing-hero__link inline-flex items-center justify-center px-5 py-3 text-sm font-semibold transition-colors">
                    Lihat Daftar Ruangan &darr;
                </a>
            </div>
        </div>
    </div>
</section>

<section class="landing-stats" aria-label="Ringkasan SIRUKA">
    <div class="landing-stats__grid">
        <div class="landing-stat-card"><p class="landing-stat-card__value tabular-nums">{{ $stats['total_rooms'] }}</p><p>Total Ruangan</p></div>
        <div class="landing-stat-card"><p class="landing-stat-card__value tabular-nums">{{ $stats['available_rooms'] }}</p><p>Ruang Tersedia</p></div>
        <div class="landing-stat-card"><p class="landing-stat-card__value tabular-nums">{{ $stats['approved_bookings'] }}</p><p>Booking Disetujui</p></div>
        <div class="landing-stat-card"><p class="landing-stat-card__value tabular-nums">{{ $stats['total_users'] }}</p><p>Pengguna Terdaftar</p></div>
    </div>
</section>

<section class="py-16 bg-white border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <p class="siruka-page-eyebrow">Solusi Digital Kampus</p>
            <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Mengapa Memilih SIRUKA?</h2>
            <p class="mt-3 text-sm sm:text-base text-slate-500 leading-relaxed">Tinggalkan proses surat-menyurat manual dan antrean panjang dengan sistem peminjaman ruangan yang terintegrasi.</p>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <article class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 border border-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base">Cek Bentrok Otomatis</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Sistem memeriksa jadwal rutin dan booking aktif secara otomatis agar tidak terjadi tabrakan waktu.</p>
            </article>

            <article class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 border border-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base">Ketersediaan Real-Time</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Informasi status ruangan, kapasitas, dan jadwal pemeliharaan diperbarui secara langsung setiap saat.</p>
            </article>

            <article class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 border border-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base">Persetujuan Transparan</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Admin jurusan dapat menyetujui atau menolak pengajuan disertai catatan yang langsung terlihat oleh peminjam.</p>
            </article>

            <article class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 border border-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="font-bold text-slate-900 text-base">Riwayat &amp; Bukti Terarsip</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Seluruh riwayat peminjaman tersimpan rapi dengan surat bukti izin cetak serta rekap laporan resmi.</p>
            </article>
        </div>
    </div>
</section>

<section id="ruangan" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Eksplorasi Sarana</p>
            <h2 class="siruka-page-title">Daftar Ruangan Kampus</h2>
            <p class="siruka-page-subtitle">Pilih ruangan yang sesuai dengan kapasitas dan fasilitas yang Anda butuhkan.</p>
        </div>
        <div class="text-sm text-slate-500 font-medium tabular-nums">
            Menampilkan {{ $rooms->total() }} ruangan terdaftar
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <form action="{{ route('home') }}#ruangan" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="siruka-label">Cari Nama / Kode</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: GIK, Lab, MIPA..." class="siruka-field">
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
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['search', 'gedung', 'facility_id', 'min_kapasitas']))
                    <a href="{{ route('home') }}#ruangan" class="siruka-secondary-button">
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
                            <span class="text-blue-700 font-semibold whitespace-nowrap tabular-nums">{{ $room->kapasitas }} Orang</span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition-colors leading-snug line-clamp-1">
                            {{ $room->nama }}
                        </h3>

                        <p class="text-sm text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $room->deskripsi ?? 'Ruangan serbaguna untuk aktivitas akademik dan kegiatan kemahasiswaan kampus.' }}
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
                        <a href="{{ route('public.rooms.show', $room) }}" class="text-xs font-semibold text-slate-600 hover:text-blue-700 inline-flex items-center transition-colors">
                            Lihat Jadwal &rarr;
                        </a>

                        @auth
                            @if(auth()->user()->isPeminjam() && $room->status === 'tersedia')
                                <a href="{{ route('peminjam.bookings.create', ['room_id' => $room->id]) }}" class="siruka-pill bg-blue-600 text-white border border-blue-600 hover:bg-blue-700">
                                    Booking Sekarang
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="siruka-pill siruka-pill-blue">
                                Booking Ruangan
                            </a>
                        @endauth
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200">
                <p class="text-base font-bold text-slate-800">Tidak ada ruangan yang cocok dengan kriteria filter</p>
                <p class="text-sm text-slate-500 mt-1.5">Coba ubah kata kunci pencarian atau reset filter Anda.</p>
                <div class="mt-5">
                    <a href="{{ route('home') }}#ruangan" class="siruka-primary-button">Reset Semua Filter</a>
                </div>
            </div>
        @endforelse
    </div>

    @if($rooms->hasPages())
        <div class="pt-2">
            {{ $rooms->links() }}
        </div>
    @endif
</section>

<section id="alur" class="booking-flow-section py-16 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-xs font-bold uppercase tracking-widest">Sederhana &amp; Cepat</h2>
            <p class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight">Alur Peminjaman 4 Langkah</p>
            <p class="booking-flow-muted mt-3 text-sm sm:text-base leading-relaxed">Mudah, praktis, dan dapat diakses dari mana saja tanpa antre ke ruang administrasi.</p>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="booking-flow-card p-7 rounded-2xl border backdrop-blur-sm flex flex-col items-center text-center transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-600 text-white font-extrabold text-lg flex items-center justify-center shadow-md tabular-nums">1</div>
                <h3 class="font-bold text-base">Pilih Ruangan</h3>
                <p class="booking-flow-muted text-sm leading-relaxed">Eksplorasi ruangan, cek fasilitas, kapasitas, serta jadwal terpakai pada tanggal yang diinginkan.</p>
            </div>

            <div class="booking-flow-card p-7 rounded-2xl border backdrop-blur-sm flex flex-col items-center text-center transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-600 text-white font-extrabold text-lg flex items-center justify-center shadow-md tabular-nums">2</div>
                <h3 class="font-bold text-base">Isi Form Booking</h3>
                <p class="booking-flow-muted text-sm leading-relaxed">Tentukan tanggal, jam mulai dan selesai, keperluan kegiatan, serta jumlah estimasi peserta.</p>
            </div>

            <div class="booking-flow-card p-7 rounded-2xl border backdrop-blur-sm flex flex-col items-center text-center transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-600 text-white font-extrabold text-lg flex items-center justify-center shadow-md tabular-nums">3</div>
                <h3 class="font-bold text-base">Verifikasi Admin</h3>
                <p class="booking-flow-muted text-sm leading-relaxed">Admin jurusan meninjau pengajuan secara online dan memberikan persetujuan atau catatan jelas.</p>
            </div>

            <div class="booking-flow-card p-7 rounded-2xl border backdrop-blur-sm flex flex-col items-center text-center transition-all space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-600 text-white font-extrabold text-lg flex items-center justify-center shadow-md tabular-nums">4</div>
                <h3 class="font-bold text-base">Ruangan Terkunci</h3>
                <p class="booking-flow-muted text-sm leading-relaxed">Setelah disetujui, jadwal otomatis terkunci di sistem dan surat bukti izin siap dicetak.</p>
            </div>
        </div>

        @guest
            <div class="mt-12 text-center">
                <a href="{{ route('register') }}" class="booking-flow-cta inline-flex items-center px-8 py-3.5 text-sm font-semibold rounded-xl shadow-lg transition-all">
                    Mulai Booking Sekarang &rarr;
                </a>
            </div>
        @endguest
    </div>
</section>
@endsection
