@extends('peminjam.rooms.layout')

@section('title', 'Katalog Ruangan')

@section('content')
<h1>Katalog ruangan kampus</h1>
<p class="muted">Slot kosong dihitung dari jadwal rutin pada hari Senin–Jumat, pukul 07.30–17.30 WIB. Slot ini belum memperhitungkan peminjaman satu kali.</p>
<form class="filters" method="get" action="{{ route('peminjam.rooms.index') }}">
    <label for="q">Nama, kode, atau gedung
        <input id="q" name="q" type="search" value="{{ request('q') }}">
    </label>
    <label for="kapasitas_min">Kapasitas minimal
        <input id="kapasitas_min" name="kapasitas_min" type="number" min="1" value="{{ request('kapasitas_min') }}">
    </label>
    <label for="facility_id">Fasilitas
        <select id="facility_id" name="facility_id"><option value="">Semua fasilitas</option>
            @foreach ($facilities as $facility)<option value="{{ $facility->id }}" @selected(request('facility_id') == $facility->id)>{{ $facility->name }}</option>@endforeach
        </select>
    </label>
    <button type="submit">Terapkan filter</button>
</form>
<div class="grid">
    @forelse ($rooms as $room)
        <article class="card">
            @if ($room->photo_path)
                <a href="{{ route('peminjam.rooms.show', $room) }}"><img src="{{ Storage::disk('public')->url($room->photo_path) }}" alt="Foto {{ $room->name }}"></a>
            @endif
            <h2><a href="{{ route('peminjam.rooms.show', $room) }}">{{ $room->name }}</a></h2>
            <p>{{ $room->code }} · {{ $room->building }} · Kapasitas {{ $room->capacity }} orang</p>
            <strong>Fasilitas</strong>
            <p>{{ $room->facilities->pluck('name')->join(', ') ?: 'Belum ada data fasilitas' }}</p>
            <strong>Slot kosong rutin</strong>
            @foreach ($availabilityByRoom[$room->id] as $dayAvailability)
                <p><strong>{{ $dayAvailability['hari'] }}:</strong>
                    @forelse ($dayAvailability['slots'] as $slot)
                        <span class="slot">{{ $slot['mulai'] }}–{{ $slot['selesai'] }}</span>
                    @empty
                        <span class="muted">Tidak ada slot kosong</span>
                    @endforelse
                </p>
            @endforeach
            <a class="button" href="{{ route('peminjam.rooms.show', $room) }}">Lihat detail dan jadwal</a>
        </article>
    @empty
        <p>Tidak ada ruangan yang sesuai dengan filter.</p>
    @endforelse
</div>
{{ $rooms->links() }}
@endsection
