@php
    $editing = $room->exists;
    $hasOldInput = session()->has('_old_input');
    $oldFacilities = collect(old('facilities', []))->keyBy('facility_id');
@endphp
<form method="post" action="{{ $editing ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($editing) @method('put') @endif
    <label for="code">Kode ruangan</label>
    <input id="code" name="code" type="text" maxlength="30" required value="{{ old('code', $room->code) }}">
    <label for="name">Nama ruangan</label>
    <input id="name" name="name" type="text" required value="{{ old('name', $room->name) }}">
    <label for="building">Gedung</label>
    <input id="building" name="building" type="text" required value="{{ old('building', $room->building) }}">
    <label for="floor">Lantai</label>
    <input id="floor" name="floor" type="text" value="{{ old('floor', $room->floor) }}">
    <label for="capacity">Kapasitas (orang)</label>
    <input id="capacity" name="capacity" type="number" min="1" max="65535" required value="{{ old('capacity', $room->capacity) }}">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $room->description) }}</textarea>
    <label for="photo">Foto ruangan (JPG, PNG, atau WebP, maks. 4 MB)</label>
    <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp">
    @if ($room->photo_path)
        <p class="muted">Foto saat ini: <a href="{{ Storage::disk('public')->url($room->photo_path) }}" target="_blank" rel="noopener">Lihat foto</a>. Unggah foto baru untuk menggantinya.</p>
    @endif
    <label><input name="is_active" type="hidden" value="0"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $room->is_active))> Ruangan aktif</label>
    <h2>Fasilitas dan inventaris</h2>
    @forelse ($facilityEntries as $index => $entry)
        @php
            $facility = $entry['facility'];
            $oldEntry = $oldFacilities->get($facility->id);
            $selected = $hasOldInput ? $oldEntry !== null : $entry['selected'];
        @endphp
        <div class="facility-row">
            <label>
                <input type="checkbox" data-facility-toggle name="facilities[{{ $index }}][facility_id]" value="{{ $facility->id }}" @checked($selected)>
                {{ $facility->name }}
            </label>
            <div><label for="facility-quantity-{{ $facility->id }}">Jumlah</label>
                <input id="facility-quantity-{{ $facility->id }}" data-facility-detail type="number" min="1" name="facilities[{{ $index }}][jumlah]" value="{{ old("facilities.$index.jumlah", $oldEntry['jumlah'] ?? $entry['jumlah']) }}" @disabled(!$selected)>
            </div>
            <div><label for="facility-condition-{{ $facility->id }}">Kondisi</label>
                <input id="facility-condition-{{ $facility->id }}" data-facility-detail type="text" maxlength="100" name="facilities[{{ $index }}][kondisi]" value="{{ old("facilities.$index.kondisi", $oldEntry['kondisi'] ?? $entry['kondisi']) }}" @disabled(!$selected)>
            </div>
        </div>
    @empty
        <p class="muted">Belum ada fasilitas. Tambahkan fasilitas terlebih dahulu.</p>
    @endforelse
    <p class="actions"><button type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan ruangan' }}</button><a href="{{ route('admin.rooms.index') }}">Batal</a></p>
</form>
<script>
    document.querySelectorAll('[data-facility-toggle]').forEach((checkbox) => {
        checkbox.addEventListener('change', () => {
            checkbox.closest('.facility-row').querySelectorAll('[data-facility-detail]').forEach((input) => {
                input.disabled = !checkbox.checked;
            });
        });
    });
</script>
