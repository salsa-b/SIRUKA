@extends('admin.rooms.layout')

@section('title', $room->name)

@section('content')
<div class="actions"><h1>{{ $room->name }}</h1><a class="button" href="{{ route('admin.rooms.edit', $room) }}">Ubah ruangan</a></div>
<p><strong>Kode:</strong> {{ $room->code }} | <strong>Gedung:</strong> {{ $room->building }} | <strong>Lantai:</strong> {{ $room->floor ?: '—' }}</p>
<p><strong>Kapasitas:</strong> {{ $room->capacity }} orang | <strong>Status:</strong> {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</p>
<p>{{ $room->description }}</p>
@if ($room->photo_path)
    <p><img class="room-photo" src="{{ Storage::disk('public')->url($room->photo_path) }}" alt="Foto {{ $room->name }}"></p>
@endif
<h2>Fasilitas</h2>
<ul>
    @forelse ($room->facilities as $facility)
        <li>{{ $facility->name }} — {{ $facility->pivot->jumlah }} unit, kondisi {{ $facility->pivot->kondisi }}</li>
    @empty
        <li>Tidak ada fasilitas terdaftar.</li>
    @endforelse
</ul>
<h2>Jadwal rutin</h2>
<table><thead><tr><th>Hari</th><th>Waktu</th><th>Mata kuliah / Kegiatan</th></tr></thead><tbody>
    @forelse ($room->schedules as $schedule)
        <tr><td>{{ $schedule->hari }}</td><td>{{ substr($schedule->jam_mulai, 0, 5) }}–{{ substr($schedule->jam_selesai, 0, 5) }}</td><td>{{ $schedule->mata_kuliah ?: $schedule->kegiatan }}</td></tr>
    @empty
        <tr><td colspan="3">Belum ada jadwal rutin.</td></tr>
    @endforelse
</tbody></table>
<p><a href="{{ route('admin.rooms.index') }}">Kembali ke daftar ruangan</a></p>
@endsection
