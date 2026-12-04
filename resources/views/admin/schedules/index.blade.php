@extends('admin.rooms.layout')

@section('title', 'Jadwal Rutin Ruangan')

@section('content')
<div class="actions"><h1>Jadwal rutin ruangan</h1><a class="button" href="{{ route('admin.schedules.create') }}">Tambah jadwal</a></div>
<form method="get" action="{{ route('admin.schedules.index') }}" class="actions">
    <label for="room_id">Ruangan</label>
    <select id="room_id" name="room_id"><option value="">Semua ruangan</option>
        @foreach ($rooms as $room)<option value="{{ $room->id }}" @selected(request('room_id') == $room->id)>{{ $room->code }} — {{ $room->name }}</option>@endforeach
    </select>
    <label for="hari">Hari</label>
    <select id="hari" name="hari"><option value="">Semua hari</option>
        @foreach ($days as $day)<option value="{{ $day }}" @selected(request('hari') === $day)>{{ $day }}</option>@endforeach
    </select>
    <button type="submit">Filter</button>
</form>
<table>
    <thead><tr><th>Ruangan</th><th>Hari</th><th>Waktu</th><th>Mata kuliah / Kegiatan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($schedules as $schedule)
        <tr>
            <td>{{ $schedule->room->code }} — {{ $schedule->room->name }}</td>
            <td>{{ $schedule->hari }}</td>
            <td>{{ substr($schedule->jam_mulai, 0, 5) }}–{{ substr($schedule->jam_selesai, 0, 5) }}</td>
            <td>{{ $schedule->mata_kuliah ?: $schedule->kegiatan }}</td>
            <td><div class="actions"><a href="{{ route('admin.schedules.show', $schedule) }}">Detail</a><a href="{{ route('admin.schedules.edit', $schedule) }}">Ubah</a>
                <form class="inline" method="post" action="{{ route('admin.schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal rutin ini?')">
                    @csrf @method('delete')<button class="danger" type="submit">Hapus</button>
                </form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="5">Belum ada jadwal rutin.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $schedules->links() }}
@endsection
