@extends('admin.rooms.layout')

@section('title', 'Master Fasilitas')

@section('content')
<div class="actions"><h1>Master Fasilitas</h1><a class="button" href="{{ route('admin.facilities.create') }}">Tambah fasilitas</a></div>
<table>
    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Ruangan memakai fasilitas</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($facilities as $facility)
        <tr>
            <td>{{ $facility->name }}</td>
            <td>{{ $facility->description ?: '—' }}</td>
            <td>{{ $facility->rooms_count }}</td>
            <td><div class="actions"><a href="{{ route('admin.facilities.show', $facility) }}">Detail</a><a href="{{ route('admin.facilities.edit', $facility) }}">Ubah</a>
                <form class="inline" method="post" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini dari semua ruangan?')">
                    @csrf @method('delete')<button class="danger" type="submit">Hapus</button>
                </form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="4">Belum ada data fasilitas.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $facilities->links() }}
@endsection
