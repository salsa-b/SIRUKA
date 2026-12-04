@extends('admin.rooms.layout')

@section('title', $facility->name)

@section('content')
<div class="actions"><h1>{{ $facility->name }}</h1><a class="button" href="{{ route('admin.facilities.edit', $facility) }}">Ubah fasilitas</a></div>
<p>{{ $facility->description }}</p>
<h2>Ruangan yang menggunakan</h2>
<table><thead><tr><th>Ruangan</th><th>Gedung</th><th>Jumlah</th><th>Kondisi</th></tr></thead><tbody>
    @forelse ($facility->rooms as $room)
        <tr><td><a href="{{ route('admin.rooms.show', $room) }}">{{ $room->code }} — {{ $room->name }}</a></td><td>{{ $room->building }}</td><td>{{ $room->pivot->jumlah }}</td><td>{{ $room->pivot->kondisi }}</td></tr>
    @empty
        <tr><td colspan="4">Fasilitas ini belum dikaitkan dengan ruangan.</td></tr>
    @endforelse
</tbody></table>
<p><a href="{{ route('admin.facilities.index') }}">Kembali ke fasilitas</a></p>
@endsection
