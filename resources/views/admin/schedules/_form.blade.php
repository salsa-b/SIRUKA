<form method="post" action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}">
    @csrf
    @if ($schedule->exists) @method('put') @endif
    <label for="room_id">Ruangan</label>
    <select id="room_id" name="room_id" required>
        <option value="">Pilih ruangan</option>
        @foreach ($rooms as $room)
            <option value="{{ $room->id }}" @selected(old('room_id', $schedule->room_id) == $room->id)>{{ $room->code }} — {{ $room->name }}{{ $room->is_active ? '' : ' (nonaktif)' }}</option>
        @endforeach
    </select>
    <label for="hari">Hari</label>
    <select id="hari" name="hari" required>
        <option value="">Pilih hari</option>
        @foreach ($days as $day)<option value="{{ $day }}" @selected(old('hari', $schedule->hari) === $day)>{{ $day }}</option>@endforeach
    </select>
    <label for="jam_mulai">Jam mulai</label>
    <input id="jam_mulai" name="jam_mulai" type="time" required value="{{ old('jam_mulai', $schedule->jam_mulai ? substr($schedule->jam_mulai, 0, 5) : '') }}">
    <label for="jam_selesai">Jam selesai</label>
    <input id="jam_selesai" name="jam_selesai" type="time" required value="{{ old('jam_selesai', $schedule->jam_selesai ? substr($schedule->jam_selesai, 0, 5) : '') }}">
    <label for="mata_kuliah">Mata kuliah (isi mata kuliah atau kegiatan)</label>
    <input id="mata_kuliah" name="mata_kuliah" type="text" maxlength="255" value="{{ old('mata_kuliah', $schedule->mata_kuliah) }}">
    <label for="kegiatan">Kegiatan rutin (opsional jika mata kuliah diisi)</label>
    <input id="kegiatan" name="kegiatan" type="text" maxlength="255" value="{{ old('kegiatan', $schedule->kegiatan) }}">
    <p class="actions"><button type="submit">{{ $schedule->exists ? 'Simpan perubahan' : 'Simpan jadwal' }}</button><a href="{{ route('admin.schedules.index') }}">Batal</a></p>
</form>
