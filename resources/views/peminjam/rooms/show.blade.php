@extends(auth()->check() && auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->check() ? 'layouts.peminjam' : 'layouts.app'))

@section('title', 'Detail Ruangan - ' . $room->nama)
@section('page_title', 'Detail Ruangan')

@section('content')
<div class="max-w-5xl mx-auto {{ auth()->check() ? '' : 'px-4 sm:px-6 lg:px-8 py-8 sm:py-10' }} space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ auth()->check() && auth()->user()->isPeminjam() ? route('peminjam.rooms.index') : route('home') . '#ruangan' }}"
            class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Daftar Ruangan
        </a>

        @if($room->status === 'tersedia')
            @auth
                @if(auth()->user()->isPeminjam())
                    <a href="{{ route('peminjam.bookings.create', ['room_id' => $room->id, 'tanggal' => $selectedDate]) }}" class="siruka-primary-button self-start sm:self-auto">
                        + Pinjam Ruangan Ini
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="siruka-primary-button self-start sm:self-auto">
                    Masuk untuk Meminjam
                </a>
            @endauth
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
            <div class="lg:col-span-5 relative bg-slate-900 min-h-[260px] lg:min-h-full">
                <img src="{{ $room->foto_url }}" alt="{{ $room->nama }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                <div class="absolute top-4 left-4">
                    <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-slate-900/80 text-white backdrop-blur-sm tabular-nums">
                        {{ $room->kode }}
                    </span>
                </div>
                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white text-xs">
                    <span class="font-semibold">{{ $room->gedung }} &bull; Lt. {{ $room->lantai }}</span>
                    <span class="px-2.5 py-1 rounded-full font-semibold {{ $room->status === 'tersedia' ? 'bg-emerald-500' : 'bg-rose-600' }}">
                        {{ ucfirst($room->status) }}
                    </span>
                </div>
            </div>

            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-5">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $room->nama }}</h1>
                        <p class="text-sm text-slate-500 mt-1.5">{{ $room->gedung }} &bull; Lantai {{ $room->lantai }}</p>
                    </div>

                    <div class="flex flex-wrap gap-2.5">
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold tabular-nums">
                            Kapasitas: {{ $room->kapasitas }} Orang
                        </span>
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold tabular-nums">
                            {{ $room->facilities->count() }} Fasilitas Terdaftar
                        </span>
                    </div>

                    <div>
                        <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Deskripsi Ruangan</h2>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                            {{ $room->deskripsi ?? 'Tidak ada keterangan tambahan mengenai ruangan ini.' }}
                        </p>
                    </div>

                    <div>
                        <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5">Fasilitas Tersedia</h2>
                        <div class="flex flex-wrap gap-2">
                            @forelse($room->facilities as $fac)
                                <span class="px-3 py-1.5 rounded-lg bg-slate-50 text-slate-700 text-xs font-medium border border-slate-200">
                                    ✓ {{ $fac->nama_fasilitas }} &middot; {{ $fac->pivot->jumlah }} unit &middot; {{ ucfirst($fac->pivot->kondisi) }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Tidak ada fasilitas khusus yang terdata.</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                @if($room->status === 'maintenance')
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 leading-relaxed">
                        Ruangan ini sedang dalam pemeliharaan (Maintenance) dan tidak menerima pengajuan peminjaman baru saat ini.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between pb-5 border-b border-slate-200 gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Jadwal Pemakaian Ruangan</h2>
                <p class="text-sm text-slate-500 mt-1">Jadwal kuliah rutin dan peminjaman yang disetujui mengunci jam tersebut.</p>
            </div>

            <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2.5">
                <input type="date" name="tanggal" value="{{ $selectedDate }}" min="{{ \Carbon\Carbon::today()->toDateString() }}" class="siruka-field w-auto">
                <button type="submit" class="siruka-primary-button whitespace-nowrap">
                    Cek Tanggal
                </button>
            </form>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="text-sm font-bold text-slate-800">
                Jadwal pada: <span class="text-blue-700">{{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM Y') }}</span>
            </h3>

            <div class="flex flex-wrap items-center gap-4 text-xs font-semibold">
                <span class="inline-flex items-center text-emerald-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2"></span>
                    Disetujui (Terkunci)
                </span>
                <span class="inline-flex items-center text-amber-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 mr-2"></span>
                    Menunggu Persetujuan
                </span>
            </div>
        </div>

        @if($selectedDaySchedules->isEmpty() && $approvedBookings->count() === 0 && $pendingBookings->count() === 0)
            <div class="p-8 text-center bg-emerald-50/60 rounded-2xl border border-emerald-200 space-y-2">
                <p class="text-base font-bold text-emerald-900">Ruangan Tersedia Sepanjang Hari</p>
                <p class="text-sm text-emerald-700">Belum ada jadwal pemakaian pada tanggal ini. Anda bebas memilih jam peminjaman.</p>
                @if($room->status === 'tersedia')
                    @auth
                        @if(auth()->user()->isPeminjam())
                            <div class="pt-3">
                                <a href="{{ route('peminjam.bookings.create', ['room_id' => $room->id, 'tanggal' => $selectedDate]) }}" class="siruka-primary-button">
                                    Pesan untuk Tanggal Ini &rarr;
                                </a>
                            </div>
                        @endif
                    @endauth
                @endif
            </div>
        @else
            <div class="space-y-3.5">
                @foreach($selectedDaySchedules as $fixedSchedule)
                    <div class="p-4 sm:p-5 rounded-xl bg-blue-50 border border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Kuliah {{ ucfirst($fixedSchedule->jenis) }} &bull; Jadwal Tetap</span>
                            <p class="text-sm font-bold text-slate-900">{{ $fixedSchedule->nama_kegiatan }}</p>
                            <p class="text-xs text-slate-600">{{ $fixedSchedule->kelas ?: 'Kegiatan akademik' }} &bull; {{ $fixedSchedule->periode }}</p>
                        </div>
                        <span class="room-schedule-time rounded-xl px-3.5 py-2 text-xs font-semibold tabular-nums self-start sm:self-auto">{{ substr($fixedSchedule->jam_mulai, 0, 5) }} - {{ substr($fixedSchedule->jam_selesai, 0, 5) }} WIB</span>
                    </div>
                @endforeach

                @foreach($approvedBookings as $ab)
                    <div class="p-4 sm:p-5 rounded-xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold uppercase tracking-wider text-emerald-800">Terkunci &bull; Disetujui</span>
                                <span class="text-slate-600">&bull; Peminjam: <strong class="text-slate-800">{{ $ab->user->name }}</strong></span>
                            </div>
                            <p class="text-sm font-bold text-slate-900">"{{ $ab->keperluan }}"</p>
                            <p class="text-xs text-slate-600 tabular-nums">{{ $ab->jumlah_peserta }} Peserta</p>
                        </div>
                        <span class="inline-flex items-center px-3.5 py-2 rounded-xl bg-emerald-600 text-white font-semibold text-xs tabular-nums self-start sm:self-auto">
                            {{ substr($ab->jam_mulai, 0, 5) }} - {{ substr($ab->jam_selesai, 0, 5) }} WIB
                        </span>
                    </div>
                @endforeach

                @foreach($pendingBookings as $pb)
                    <div class="p-4 sm:p-5 rounded-xl bg-amber-50/80 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold uppercase tracking-wider text-amber-800">Menunggu Persetujuan Admin</span>
                                <span class="text-slate-600">&bull; Peminjam: <strong class="text-slate-800">{{ $pb->user->name }}</strong></span>
                            </div>
                            <p class="text-sm font-semibold text-slate-800">"{{ $pb->keperluan }}"</p>
                        </div>
                        <span class="inline-flex items-center px-3.5 py-2 rounded-xl bg-amber-100 text-amber-800 border border-amber-300 font-semibold text-xs tabular-nums self-start sm:self-auto">
                            {{ substr($pb->jam_mulai, 0, 5) }} - {{ substr($pb->jam_selesai, 0, 5) }} WIB
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Jadwal Rutin Mingguan</h2>
            <p class="text-sm text-slate-500 mt-1">Pola perkuliahan reguler yang menjadi acuan ketersediaan ruangan.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @forelse($daySchedules->groupBy('day_of_week') as $weekday => $weekdaySchedules)
                <article class="rounded-xl border border-blue-100 bg-blue-50/40 p-5 space-y-2.5">
                    <h3 class="text-sm font-bold text-blue-800">{{ [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'][$weekday] }}</h3>
                    @foreach($weekdaySchedules as $weeklySchedule)
                        <p class="text-xs text-slate-700 leading-relaxed tabular-nums">
                            <strong class="text-blue-700">{{ substr($weeklySchedule->jam_mulai, 0, 5) }} - {{ substr($weeklySchedule->jam_selesai, 0, 5) }}</strong>
                            &middot; {{ $weeklySchedule->nama_kegiatan }}
                            <span class="text-slate-500">({{ ucfirst($weeklySchedule->jenis) }})</span>
                        </p>
                    @endforeach
                </article>
            @empty
                <p class="text-sm text-slate-500">Jadwal rutin ruangan belum dimasukkan.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Jadwal Mendatang</h2>
                <p class="text-sm text-slate-500 mt-1">Daftar peminjaman yang telah disetujui untuk ruangan ini.</p>
            </div>
            <span class="text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-100 rounded-full px-3.5 py-1.5 self-start sm:self-auto">Maksimal 12 jadwal</span>
        </div>

        <div class="space-y-3.5">
            @forelse($upcomingBookings as $upcomingBooking)
                <article class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-blue-100 bg-blue-50/60 p-5">
                    <div class="space-y-1">
                        <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($upcomingBooking->tanggal)->isoFormat('dddd, D MMMM Y') }}</p>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $upcomingBooking->keperluan }} <span class="text-slate-500 tabular-nums">&middot; {{ $upcomingBooking->jumlah_peserta }} peserta</span></p>
                    </div>
                    <div class="sm:text-right">
                        <span class="inline-flex rounded-xl bg-blue-700 text-white px-3.5 py-2 text-xs font-semibold tabular-nums">{{ substr($upcomingBooking->jam_mulai, 0, 5) }} - {{ substr($upcomingBooking->jam_selesai, 0, 5) }} WIB</span>
                        <p class="text-xs text-slate-500 mt-1">Disetujui</p>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-blue-200 bg-blue-50/50 p-8 text-center">
                    <p class="text-sm font-bold text-slate-800">Belum ada jadwal mendatang</p>
                    <p class="text-xs text-slate-500 mt-1.5">Jadwal yang disetujui untuk ruangan ini akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
