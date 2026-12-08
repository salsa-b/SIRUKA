@extends('layouts.admin')

@section('title', 'Master Ruangan')
@section('page_title', 'Master Ruangan')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Master Data</p>
            <h1 class="siruka-page-title">Master Ruangan</h1>
            <p class="siruka-page-subtitle">Kelola data ruangan kampus, fasilitas terpasang, dan status ketersediaan.</p>
        </div>
        <a href="{{ route('admin.rooms.create') }}" class="siruka-primary-button self-start sm:self-auto">
            + Tambah Ruangan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.rooms.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="siruka-label">Cari Nama, Kode, atau Gedung</label>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Contoh: GIK, Lab RPL..." class="siruka-field">
            </div>
            <div>
                <label class="siruka-label">Gedung</label>
                <select name="gedung" class="siruka-field">
                    <option value="">Semua Gedung</option>
                    @foreach($gedungs as $building)
                        <option value="{{ $building }}" @selected(request('gedung') === $building)>{{ $building }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="siruka-label">Status</label>
                <select name="status" class="siruka-field">
                    <option value="">Semua Status</option>
                    <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                    <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">Cari</button>
                @if(request()->hasAny(['search', 'gedung', 'status']))
                    <a href="{{ route('admin.rooms.index') }}" class="siruka-secondary-button">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="px-4 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Ruangan Kampus</h2>
                <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $rooms->total() }} ruangan terdaftar</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-4">Kode</th>
                        <th class="px-4 py-4">Nama Ruangan</th>
                        <th class="px-4 py-4">Gedung / Lantai</th>
                        <th class="px-4 py-4">Kapasitas</th>
                        <th class="px-4 py-4">Fasilitas</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rooms as $room)
                        @php($roomData = ['kode' => $room->kode, 'nama' => $room->nama, 'gedung' => $room->gedung, 'lantai' => 'Lantai ' . $room->lantai, 'kapasitas' => $room->kapasitas . ' orang', 'status' => ucfirst($room->status), 'deskripsi' => $room->deskripsi, 'facilities' => $room->facilities->pluck('nama_fasilitas')->implode(', ')])
                        <tr class="transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-block font-mono text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200">{{ $room->kode }}</span>
                            </td>
                            <td class="px-4 py-4 font-semibold text-slate-900">{{ $room->nama }}</td>
                            <td class="px-4 py-4 text-slate-600">
                                <div class="font-medium text-slate-800">{{ $room->gedung }}</div>
                                <div class="text-xs text-slate-500">Lantai {{ $room->lantai }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap font-medium text-slate-700 tabular-nums">{{ $room->kapasitas }} orang</td>
                            <td class="px-4 py-4">
                                <div class="flex max-w-xs flex-wrap gap-1">
                                    @forelse($room->facilities->take(3) as $facility)
                                        <span class="rounded-md bg-blue-50 border border-blue-100 px-2 py-0.5 text-[11px] font-medium text-blue-700">{{ $facility->nama_fasilitas }}</span>
                                    @empty
                                        <span class="text-xs text-slate-400">—</span>
                                    @endforelse
                                    @if($room->facilities->count() > 3)
                                        <span class="rounded-md bg-slate-100 border border-slate-200 px-2 py-0.5 text-[11px] font-semibold text-slate-600">+{{ $room->facilities->count() - 3 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($room->status === 'tersedia')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">Tersedia</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">Maintenance</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <div class="room-actions">
                                    <button type="button" class="siruka-pill siruka-pill-slate" data-room-details="{{ json_encode($roomData) }}">Lihat</button>
                                    <a class="siruka-pill siruka-pill-blue" href="{{ route('admin.rooms.edit', $room) }}">Edit</a>
                                    <form action="{{ route('admin.rooms.toggle-status', $room) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="siruka-pill {{ $room->status === 'tersedia' ? 'siruka-pill-amber' : 'siruka-pill-emerald' }}" title="Ubah Status Ruangan">
                                            {{ $room->status === 'tersedia' ? 'Maintenance' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Hapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="siruka-pill siruka-pill-rose">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">Ruangan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rooms->hasPages())
            <div class="border-t border-slate-200 px-4 py-4">{{ $rooms->links() }}</div>
        @endif
    </section>

    <dialog id="room-view-modal" class="siruka-modal siruka-modal--small">
        <div class="siruka-modal__header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Detail Ruangan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Informasi lengkap kapasitas dan fasilitas ruangan.</p>
            </div>
            <button type="button" class="siruka-modal__close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        </div>
        <dl class="inventory-details mt-5 grid grid-cols-2 gap-4 text-sm">
            <div><dt>Kode Ruangan</dt><dd data-room-detail="kode" class="mt-0.5"></dd></div>
            <div><dt>Status</dt><dd data-room-detail="status" class="mt-0.5"></dd></div>
            <div class="col-span-2"><dt>Nama Ruangan</dt><dd data-room-detail="nama" class="mt-0.5"></dd></div>
            <div><dt>Gedung</dt><dd data-room-detail="gedung" class="mt-0.5"></dd></div>
            <div><dt>Lantai</dt><dd data-room-detail="lantai" class="mt-0.5"></dd></div>
            <div class="col-span-2"><dt>Kapasitas</dt><dd data-room-detail="kapasitas" class="mt-0.5"></dd></div>
            <div class="col-span-2"><dt>Fasilitas</dt><dd data-room-detail="facilities" class="mt-0.5 font-normal text-slate-700"></dd></div>
            <div class="col-span-2"><dt>Deskripsi</dt><dd data-room-detail="deskripsi" class="mt-0.5 font-normal text-slate-700"></dd></div>
        </dl>
    </dialog>
</div>
<script>
    document.querySelectorAll('[data-room-details]').forEach((button) => button.addEventListener('click', () => {
        const room = JSON.parse(button.dataset.roomDetails);
        Object.entries(room).forEach(([field, value]) => {
            const output = document.querySelector(`[data-room-detail="${field}"]`);
            if (output) output.textContent = value || '—';
        });
        document.getElementById('room-view-modal').showModal();
    }));
</script>
@endsection
