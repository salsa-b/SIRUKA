@extends('admin.rooms.layout')

@section('title', 'Daftar Ruangan')

@section('content')
<div class="actions">
    <h1>Master Ruangan</h1>
    <a class="button" href="{{ route('admin.rooms.create') }}">Tambah ruangan</a>
</div>
<form method="get" action="{{ route('admin.rooms.index') }}">
    <label for="q">Cari nama, kode, atau gedung</label>
    <div class="actions"><input id="q" name="q" type="text" value="{{ request('q') }}"><button type="submit">Cari</button></div>
</form>
<table>
    <thead><tr><th>Kode / Ruangan</th><th>Gedung / Lantai</th><th>Kapasitas</th><th>Status</th><th>Fasilitas</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($rooms as $room)
        <tr>
            <td>{{ $room->code }}<br><strong>{{ $room->name }}</strong></td>
            <td>{{ $room->building }}<br>{{ $room->floor ?: '—' }}</td>
            <td>{{ $room->capacity }} orang</td>
            <td>{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td>{{ $room->facilities->pluck('name')->join(', ') ?: '—' }}</td>
            <td><div class="actions"><a href="{{ route('admin.rooms.show', $room) }}">Detail</a><a href="{{ route('admin.rooms.edit', $room) }}">Ubah</a>
                <form class="inline" method="post" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus ruangan ini?')">
                    @csrf @method('delete')<button class="danger" type="submit">Hapus</button>
                </form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada data ruangan.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $rooms->links() }}
@endsection
