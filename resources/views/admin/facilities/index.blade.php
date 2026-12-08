@extends('layouts.admin')

@section('title', 'Inventaris Fasilitas')
@section('page_title', 'Inventaris Fasilitas')

@section('content')
@php
    $inventoryItems = $facilities->flatMap(fn ($facility) => $facility->rooms->map(fn ($room) => ['facility' => $facility, 'room' => $room]));
    $totalUnits = $inventoryItems->sum(fn ($item) => $item['room']->pivot->jumlah);
    $goodUnits = $inventoryItems->filter(fn ($item) => $item['room']->pivot->kondisi === 'baik')->sum(fn ($item) => $item['room']->pivot->jumlah);
    $repairUnits = $inventoryItems->filter(fn ($item) => in_array($item['room']->pivot->kondisi, ['perlu perbaikan', 'rusak ringan'], true))->sum(fn ($item) => $item['room']->pivot->jumlah);
    $brokenUnits = $inventoryItems->filter(fn ($item) => $item['room']->pivot->kondisi === 'rusak berat')->sum(fn ($item) => $item['room']->pivot->jumlah);
@endphp
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Master Data</p>
            <h1 class="siruka-page-title">Inventaris Fasilitas</h1>
            <p class="siruka-page-subtitle">Pantau distribusi aset, kondisi perangkat, dan inventaris fasilitas di setiap ruangan.</p>
        </div>
        <button type="button" onclick="openInventoryModal()" class="siruka-primary-button self-start sm:self-auto">
            + Tambah Fasilitas
        </button>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <article class="admin-stat-card">
            <p>Total Aset</p>
            <strong class="text-blue-700">{{ $totalUnits }}</strong>
            <span>Unit inventaris tercatat</span>
        </article>
        <article class="admin-stat-card">
            <p>Kondisi Baik</p>
            <strong class="text-emerald-600">{{ $goodUnits }}</strong>
            <span>Siap digunakan</span>
        </article>
        <article class="admin-stat-card">
            <p>Perlu Perbaikan</p>
            <strong class="text-amber-600">{{ $repairUnits }}</strong>
            <span>Rusak ringan / perlu servis</span>
        </article>
        <article class="admin-stat-card">
            <p>Rusak Berat</p>
            <strong class="text-rose-600">{{ $brokenUnits }}</strong>
            <span>Tidak layak pakai</span>
        </article>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.facilities.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="siruka-label">Cari Fasilitas</label>
                <input name="search" value="{{ request('search') }}" placeholder="Nama fasilitas atau barang..." class="siruka-field">
            </div>
            <div>
                <label class="siruka-label">Filter Ruangan</label>
                <select name="room_id" class="siruka-field">
                    <option value="">Semua Ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected($selectedRoom === $room->id)>{{ $room->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="siruka-label">Kondisi</label>
                <select name="kondisi" class="siruka-field">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" @selected(request('kondisi') === 'baik')>Baik</option>
                    <option value="rusak ringan" @selected(request('kondisi') === 'rusak ringan')>Rusak Ringan</option>
                    <option value="perlu perbaikan" @selected(request('kondisi') === 'perlu perbaikan')>Perlu Perbaikan</option>
                    <option value="rusak berat" @selected(request('kondisi') === 'rusak berat')>Rusak Berat</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">Cari</button>
                @if(request()->hasAny(['search', 'room_id', 'kondisi', 'tahun']))
                    <a href="{{ route('admin.facilities.index') }}" class="siruka-secondary-button">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="px-4 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Inventaris Ruangan</h2>
                <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $inventoryItems->count() }} item pada halaman ini</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-4">Kode</th>
                        <th class="px-4 py-4">Nama Barang</th>
                        <th class="px-4 py-4">No. Inventaris</th>
                        <th class="px-4 py-4">Tahun</th>
                        <th class="px-4 py-4">Jml</th>
                        <th class="px-4 py-4">Ruangan</th>
                        <th class="px-4 py-4">Kondisi</th>
                        <th class="px-4 py-4">Keterangan</th>
                        <th class="px-4 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($inventoryItems as $item)
                        @php($inventoryRoom = $item['room'])
                        @php($facility = $item['facility'])
                        @continue(request('tahun') && (string) $inventoryRoom->pivot->tahun !== (string) request('tahun'))
                        @php($inventoryData = ['facility_id' => $facility->id, 'nama_fasilitas' => $facility->nama_fasilitas, 'room_id' => $inventoryRoom->id, 'kode_barang' => $inventoryRoom->pivot->kode_barang, 'nomor_inventaris' => $inventoryRoom->pivot->nomor_inventaris, 'tahun' => $inventoryRoom->pivot->tahun, 'jumlah' => $inventoryRoom->pivot->jumlah, 'kondisi' => $inventoryRoom->pivot->kondisi, 'catatan' => $inventoryRoom->pivot->catatan])
                        <tr class="transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-block font-mono text-xs font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200">{{ $inventoryRoom->pivot->kode_barang ?: $inventoryRoom->kode }}</span>
                            </td>
                            <td class="px-4 py-4 font-semibold text-slate-900">{{ $facility->nama_fasilitas }}</td>
                            <td class="px-4 py-4 text-xs text-slate-600 tabular-nums">{{ $inventoryRoom->pivot->nomor_inventaris ?: '—' }}</td>
                            <td class="px-4 py-4 text-xs text-slate-600 tabular-nums">{{ $inventoryRoom->pivot->tahun ?: '—' }}</td>
                            <td class="px-4 py-4 font-bold text-slate-900 tabular-nums">{{ $inventoryRoom->pivot->jumlah }}</td>
                            <td class="px-4 py-4 text-slate-700 font-medium">{{ $inventoryRoom->nama }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inventory-condition inventory-condition--{{ str_replace(' ', '-', $inventoryRoom->pivot->kondisi) }}">
                                    {{ ucwords($inventoryRoom->pivot->kondisi) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-500 max-w-xs">{{ $inventoryRoom->pivot->catatan ?: '—' }}</td>
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <div class="room-actions">
                                    <button type="button" class="siruka-pill siruka-pill-slate" data-view-inventory="{{ json_encode($inventoryData) }}">Lihat</button>
                                    <button type="button" class="siruka-pill siruka-pill-blue" data-edit-inventory="{{ json_encode($inventoryData) }}">Edit</button>
                                    <form action="{{ route('admin.facilities.inventory.destroy', [$inventoryRoom, $facility]) }}" method="POST" onsubmit="return confirm('Hapus aset ini dari ruangan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="siruka-pill siruka-pill-rose" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-sm text-slate-500">Belum ada data inventaris untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($facilities->hasPages())
            <div class="border-t border-slate-200 px-4 py-4">{{ $facilities->links() }}</div>
        @endif
    </section>

    <dialog id="inventory-modal" class="siruka-modal">
        <div class="siruka-modal__header">
            <div>
                <h2 id="inventory-modal-title" class="text-base font-bold text-slate-900">Tambah Fasilitas</h2>
                <p class="text-xs text-slate-500 mt-0.5">Isi data barang, ruangan penempatan, jumlah unit, dan kondisinya.</p>
            </div>
            <button type="button" class="siruka-modal__close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('admin.facilities.inventory') }}" method="POST" class="mt-5 grid gap-4 sm:grid-cols-2">
            @csrf
            <input id="inventory-facility-id" type="hidden" name="facility_id">
            <div class="sm:col-span-2">
                <label for="inventory-facility-name" class="siruka-label">Nama Fasilitas / Barang <span class="text-rose-500">*</span></label>
                <input id="inventory-facility-name" name="nama_fasilitas" required maxlength="255" placeholder="Contoh: Proyektor & Screen LCD 4K">
            </div>
            <div>
                <label for="inventory-room" class="siruka-label">Ruangan Penempatan <span class="text-rose-500">*</span></label>
                <select id="inventory-room" name="room_id" required>
                    <option value="">Pilih ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected($selectedRoom === $room->id)>{{ $room->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="inventory-condition" class="siruka-label">Kondisi <span class="text-rose-500">*</span></label>
                <select id="inventory-condition" name="kondisi" required>
                    <option value="baik">Baik</option>
                    <option value="rusak ringan">Rusak Ringan</option>
                    <option value="perlu perbaikan">Perlu Perbaikan</option>
                    <option value="rusak berat">Rusak Berat</option>
                </select>
            </div>
            <div>
                <label for="inventory-code" class="siruka-label">Kode Barang</label>
                <input id="inventory-code" name="kode_barang" maxlength="50" placeholder="Contoh: BRG-001">
            </div>
            <div>
                <label for="inventory-number" class="siruka-label">Nomor Inventaris</label>
                <input id="inventory-number" name="nomor_inventaris" maxlength="100" placeholder="Contoh: INV/ILKOM/2026/01">
            </div>
            <div>
                <label for="inventory-year" class="siruka-label">Tahun Perolehan</label>
                <input id="inventory-year" type="number" name="tahun" min="1900" max="2100" placeholder="Contoh: 2025">
            </div>
            <div>
                <label for="inventory-quantity" class="siruka-label">Jumlah Unit <span class="text-rose-500">*</span></label>
                <input id="inventory-quantity" type="number" name="jumlah" min="1" value="1" required>
            </div>
            <div class="sm:col-span-2">
                <label for="inventory-note" class="siruka-label">Keterangan / Catatan</label>
                <input id="inventory-note" name="catatan" maxlength="1000" placeholder="Catatan tambahan kondisi barang (opsional)">
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2 sm:col-span-2">
                <button type="button" class="siruka-secondary-button" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="siruka-primary-button">Simpan Fasilitas</button>
            </div>
        </form>
    </dialog>

    <dialog id="inventory-view-modal" class="siruka-modal siruka-modal--small">
        <div class="siruka-modal__header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Detail Fasilitas</h2>
                <p class="text-xs text-slate-500 mt-0.5">Rincian inventaris barang di ruangan.</p>
            </div>
            <button type="button" class="siruka-modal__close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        </div>
        <dl class="inventory-details mt-5 grid grid-cols-2 gap-4 text-sm">
            <div class="col-span-2"><dt>Nama Fasilitas</dt><dd data-detail="nama_fasilitas" class="mt-0.5"></dd></div>
            <div><dt>Kode Barang</dt><dd data-detail="kode_barang" class="mt-0.5"></dd></div>
            <div><dt>No. Inventaris</dt><dd data-detail="nomor_inventaris" class="mt-0.5"></dd></div>
            <div><dt>Tahun</dt><dd data-detail="tahun" class="mt-0.5 tabular-nums"></dd></div>
            <div><dt>Jumlah</dt><dd data-detail="jumlah" class="mt-0.5 tabular-nums"></dd></div>
            <div><dt>Ruangan</dt><dd data-detail="room_name" class="mt-0.5"></dd></div>
            <div><dt>Kondisi</dt><dd data-detail="kondisi" class="mt-0.5 capitalize"></dd></div>
            <div class="col-span-2"><dt>Keterangan</dt><dd data-detail="catatan" class="mt-0.5 font-normal text-slate-700"></dd></div>
        </dl>
    </dialog>
</div>
<script>
    function openInventoryModal() {
        const form = document.querySelector('#inventory-modal form');
        form.reset();
        document.getElementById('inventory-facility-id').value = '';
        document.getElementById('inventory-modal-title').textContent = 'Tambah Fasilitas';
        document.getElementById('inventory-modal').showModal();
    }
    document.querySelectorAll('[data-edit-inventory]').forEach((button) => button.addEventListener('click', () => {
        const item = JSON.parse(button.dataset.editInventory);
        document.getElementById('inventory-modal-title').textContent = 'Edit Fasilitas';
        document.getElementById('inventory-facility-id').value = item.facility_id;
        document.getElementById('inventory-facility-name').value = item.nama_fasilitas;
        document.getElementById('inventory-room').value = item.room_id;
        ['kode_barang', 'nomor_inventaris', 'tahun', 'jumlah', 'kondisi', 'catatan'].forEach((field) => {
            const inputName = field === 'jumlah' ? 'quantity' : field === 'kondisi' ? 'condition' : field === 'catatan' ? 'note' : field === 'kode_barang' ? 'code' : field === 'nomor_inventaris' ? 'number' : 'year';
            document.getElementById(`inventory-${inputName}`).value = item[field] ?? '';
        });
        document.getElementById('inventory-modal').showModal();
    }));
    document.querySelectorAll('[data-view-inventory]').forEach((button) => button.addEventListener('click', () => {
        const item = JSON.parse(button.dataset.viewInventory);
        const roomName = button.closest('tr').children[5].textContent.trim();
        Object.entries({ ...item, room_name: roomName }).forEach(([field, value]) => {
            const output = document.querySelector(`[data-detail="${field}"]`);
            if (output) output.textContent = value || '—';
        });
        document.getElementById('inventory-view-modal').showModal();
    }));
</script>
@endsection
