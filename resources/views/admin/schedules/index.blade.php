@extends('layouts.admin')

@section('title', 'Kelola Jadwal')
@section('page_title', 'Kelola Jadwal Ruangan')

@section('content')
@php
    $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
@endphp
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Master Data</p>
            <h1 class="siruka-page-title">Kelola Jadwal Ruangan</h1>
            <p class="siruka-page-subtitle">Jadwal kuliah rutin otomatis mengunci jam ruangan pada hari yang sama setiap minggu.</p>
        </div>
        <button type="button" onclick="document.getElementById('schedule-modal').showModal()" class="siruka-primary-button self-start sm:self-auto">
            + Tambah Jadwal
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="siruka-label">Filter Berdasarkan Ruangan</label>
                <select name="room_id" class="siruka-field">
                    <option value="">Semua Ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected((int) request('room_id') === $room->id)>{{ $room->nama }} ({{ $room->kode }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">Terapkan Filter</button>
                @if(request()->filled('room_id'))
                    <a href="{{ route('admin.schedules.index') }}" class="siruka-secondary-button">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <section class="overflow-hidden rounded-2xl bg-white shadow-sm border border-slate-200">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Jadwal Kuliah &amp; Kegiatan Rutin</h2>
                <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $schedules->total() }} jadwal terdaftar</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-6 py-4">Ruangan</th>
                        <th class="px-6 py-4">Hari &amp; Waktu</th>
                        <th class="px-6 py-4">Mata Kuliah / Kegiatan</th>
                        <th class="px-6 py-4">Jenis &amp; Kelas</th>
                        <th class="px-6 py-4">Periode</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($schedules as $schedule)
                        @php($scheduleData = ['id' => $schedule->id, 'room_id' => $schedule->room_id, 'day_of_week' => $schedule->day_of_week, 'jam_mulai' => substr($schedule->jam_mulai, 0, 5), 'jam_selesai' => substr($schedule->jam_selesai, 0, 5), 'nama_kegiatan' => $schedule->nama_kegiatan, 'jenis' => $schedule->jenis, 'kelas' => $schedule->kelas, 'periode' => $schedule->periode])
                        <tr class="transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $schedule->room->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $schedule->room->gedung }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ $dayNames[$schedule->day_of_week] ?? '-' }}</div>
                                <div class="text-xs font-semibold text-blue-600 tabular-nums">{{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }} WIB</div>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $schedule->nama_kegiatan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                    {{ ucfirst($schedule->jenis) }}
                                </span>
                                <span class="text-xs text-slate-500 ml-1.5">{{ $schedule->kelas ?: '—' }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-slate-600 whitespace-nowrap">{{ $schedule->periode }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="schedule-actions">
                                    <button type="button" class="siruka-pill siruka-pill-slate" data-view-schedule="{{ json_encode($scheduleData) }}">Lihat</button>
                                    <button type="button" class="siruka-pill siruka-pill-blue" data-edit-schedule="{{ json_encode($scheduleData) }}" data-update-url="{{ route('admin.schedules.update', $schedule) }}">Edit</button>
                                    <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="siruka-pill siruka-pill-rose">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">Belum ada jadwal kuliah rutin terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($schedules->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">{{ $schedules->links() }}</div>
        @endif
    </section>

    <dialog id="schedule-modal" class="siruka-modal">
        <div class="siruka-modal__header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Tambah Jadwal Ruangan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Masukkan jadwal kuliah, praktikum, atau kegiatan rutin mingguan.</p>
            </div>
            <button type="button" class="siruka-modal__close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('admin.schedules.store') }}" method="POST" class="mt-5 grid gap-4 sm:grid-cols-2">
            @csrf
            <div>
                <label class="siruka-label">Ruangan <span class="text-rose-500">*</span></label>
                <select name="room_id" required>
                    <option value="">Pilih ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="siruka-label">Hari <span class="text-rose-500">*</span></label>
                <select name="day_of_week" required>
                    <option value="">Pilih hari</option>
                    @foreach($dayNames as $value => $day)
                        <option value="{{ $value }}">{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="siruka-label">Nama Mata Kuliah / Kegiatan <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_kegiatan" required placeholder="Contoh: Algoritma & Pemrograman">
            </div>
            <div>
                <label class="siruka-label">Jenis Kegiatan <span class="text-rose-500">*</span></label>
                <select name="jenis" required>
                    <option value="teori">Teori</option>
                    <option value="praktikum">Praktikum</option>
                    <option value="responsi">Responsi</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="siruka-label">Jam Mulai <span class="text-rose-500">*</span></label>
                <input type="time" name="jam_mulai" required>
            </div>
            <div>
                <label class="siruka-label">Jam Selesai <span class="text-rose-500">*</span></label>
                <input type="time" name="jam_selesai" required>
            </div>
            <div>
                <label class="siruka-label">Kelas (Opsional)</label>
                <input type="text" name="kelas" placeholder="Contoh: Ilkom A">
            </div>
            <div>
                <label class="siruka-label">Periode Akademik <span class="text-rose-500">*</span></label>
                <input type="text" name="periode" value="Ganjil 2026/2027" required>
            </div>
            <div class="flex justify-end gap-2 sm:col-span-2 pt-3 border-t border-slate-100">
                <button type="button" class="siruka-secondary-button" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="siruka-primary-button">Simpan Jadwal</button>
            </div>
        </form>
    </dialog>

    <dialog id="schedule-view-modal" class="siruka-modal siruka-modal--small">
        <div class="siruka-modal__header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Detail Jadwal Ruangan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Informasi jadwal rutin yang mengunci ruangan.</p>
            </div>
            <button type="button" class="siruka-modal__close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        </div>
        <dl class="inventory-details mt-5 grid grid-cols-2 gap-4 text-sm">
            <div class="col-span-2"><dt>Ruangan</dt><dd data-schedule-detail="room" class="mt-0.5"></dd></div>
            <div><dt>Hari</dt><dd data-schedule-detail="day" class="mt-0.5"></dd></div>
            <div><dt>Waktu</dt><dd data-schedule-detail="time" class="mt-0.5 tabular-nums"></dd></div>
            <div class="col-span-2"><dt>Mata Kuliah / Kegiatan</dt><dd data-schedule-detail="nama_kegiatan" class="mt-0.5"></dd></div>
            <div><dt>Jenis</dt><dd data-schedule-detail="jenis" class="mt-0.5 capitalize"></dd></div>
            <div><dt>Kelas</dt><dd data-schedule-detail="kelas" class="mt-0.5"></dd></div>
            <div class="col-span-2"><dt>Periode</dt><dd data-schedule-detail="periode" class="mt-0.5"></dd></div>
        </dl>
    </dialog>

    <dialog id="schedule-edit-modal" class="siruka-modal">
        <div class="siruka-modal__header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Edit Jadwal Ruangan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui hari, jam, atau nama kegiatan rutin.</p>
            </div>
            <button type="button" class="siruka-modal__close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        </div>
        <form id="schedule-edit-form" method="POST" class="mt-5 grid gap-4 sm:grid-cols-2">
            @csrf
            <input type="hidden" name="_method" value="PUT">
            <div>
                <label class="siruka-label">Ruangan <span class="text-rose-500">*</span></label>
                <select id="edit-schedule-room" name="room_id" required>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="siruka-label">Hari <span class="text-rose-500">*</span></label>
                <select id="edit-schedule-day" name="day_of_week" required>
                    @foreach($dayNames as $value => $day)
                        <option value="{{ $value }}">{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="siruka-label">Nama Mata Kuliah / Kegiatan <span class="text-rose-500">*</span></label>
                <input id="edit-schedule-name" name="nama_kegiatan" required>
            </div>
            <div>
                <label class="siruka-label">Jenis Kegiatan <span class="text-rose-500">*</span></label>
                <select id="edit-schedule-type" name="jenis">
                    <option value="teori">Teori</option>
                    <option value="praktikum">Praktikum</option>
                    <option value="responsi">Responsi</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="siruka-label">Jam Mulai <span class="text-rose-500">*</span></label>
                <input id="edit-schedule-start" type="time" name="jam_mulai" required>
            </div>
            <div>
                <label class="siruka-label">Jam Selesai <span class="text-rose-500">*</span></label>
                <input id="edit-schedule-end" type="time" name="jam_selesai" required>
            </div>
            <div>
                <label class="siruka-label">Kelas (Opsional)</label>
                <input id="edit-schedule-class" name="kelas" placeholder="Kelas (opsional)">
            </div>
            <div>
                <label class="siruka-label">Periode Akademik <span class="text-rose-500">*</span></label>
                <input id="edit-schedule-period" name="periode" required>
            </div>
            <div class="flex justify-end gap-2 sm:col-span-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="this.closest('dialog').close()" class="siruka-secondary-button">Batal</button>
                <button type="submit" class="siruka-primary-button">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>
</div>
<script>
    const scheduleDays = { 1: 'Senin', 2: 'Selasa', 3: 'Rabu', 4: 'Kamis', 5: 'Jumat', 6: 'Sabtu', 7: 'Minggu' };
    document.querySelectorAll('[data-view-schedule]').forEach((button) => button.addEventListener('click', () => {
        const schedule = JSON.parse(button.dataset.viewSchedule);
        const room = button.closest('tr').children[0].querySelector('div').textContent.trim();
        const values = { room, day: scheduleDays[schedule.day_of_week], time: `${schedule.jam_mulai} - ${schedule.jam_selesai} WIB`, ...schedule };
        Object.entries(values).forEach(([key, value]) => {
            const output = document.querySelector(`[data-schedule-detail="${key}"]`);
            if (output) output.textContent = value || '—';
        });
        document.getElementById('schedule-view-modal').showModal();
    }));
    document.querySelectorAll('[data-edit-schedule]').forEach((button) => button.addEventListener('click', () => {
        const schedule = JSON.parse(button.dataset.editSchedule);
        document.getElementById('schedule-edit-form').action = button.dataset.updateUrl;
        document.getElementById('edit-schedule-room').value = schedule.room_id;
        document.getElementById('edit-schedule-day').value = schedule.day_of_week;
        document.getElementById('edit-schedule-name').value = schedule.nama_kegiatan;
        document.getElementById('edit-schedule-type').value = schedule.jenis;
        document.getElementById('edit-schedule-start').value = schedule.jam_mulai;
        document.getElementById('edit-schedule-end').value = schedule.jam_selesai;
        document.getElementById('edit-schedule-class').value = schedule.kelas || '';
        document.getElementById('edit-schedule-period').value = schedule.periode;
        document.getElementById('schedule-edit-modal').showModal();
    }));
</script>
@endsection
