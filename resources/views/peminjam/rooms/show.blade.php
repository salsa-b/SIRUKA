@extends('peminjam.rooms.layout')

@section('title', $room->name)

@section('content')
<p><a href="{{ route('peminjam.rooms.index') }}">← Kembali ke katalog</a></p>
<h1>{{ $room->name }}</h1>
<p><strong>Kode:</strong> {{ $room->code }} · <strong>Gedung:</strong> {{ $room->building }} · <strong>Lantai:</strong> {{ $room->floor ?: '—' }} · <strong>Kapasitas:</strong> {{ $room->capacity }} orang</p>
@if ($room->photo_path)
    <p><img class="room-photo" src="{{ Storage::disk('public')->url($room->photo_path) }}" alt="Foto {{ $room->name }}"></p>
@endif
<p>{{ $room->description }}</p>
<h2>Fasilitas dan inventaris</h2>
<table><thead><tr><th>Fasilitas</th><th>Jumlah</th><th>Kondisi</th></tr></thead><tbody>
    @forelse ($room->facilities as $facility)
        <tr><td>{{ $facility->name }}</td><td>{{ $facility->pivot->jumlah }}</td><td>{{ $facility->pivot->kondisi }}</td></tr>
    @empty
        <tr><td colspan="3">Belum ada fasilitas yang tercatat.</td></tr>
    @endforelse
</tbody></table>
<h2>Jadwal rutin dan slot kosong</h2>
<p class="muted">Slot kosong dihitung pada pukul 07.30–17.30 WIB, Senin–Jumat, berdasarkan jadwal rutin di bawah. Konfirmasi ketersediaan akhir mengikuti proses peminjaman.</p>
<table><thead><tr><th>Hari</th><th>Jadwal terpakai</th><th>Slot kosong rutin</th></tr></thead><tbody>
    @foreach ($availability as $dayAvailability)
        @php($daySchedules = $room->schedules->where('hari', $dayAvailability['hari']))
        <tr>
            <td>{{ $dayAvailability['hari'] }}</td>
            <td>
                @forelse ($daySchedules as $schedule)
                    <div>{{ substr($schedule->jam_mulai, 0, 5) }}–{{ substr($schedule->jam_selesai, 0, 5) }} · {{ $schedule->mata_kuliah ?: $schedule->kegiatan }}</div>
                @empty
                    <span class="muted">Tidak ada jadwal rutin</span>
                @endforelse
            </td>
            <td>
                @forelse ($dayAvailability['slots'] as $slot)
                    <span class="slot">{{ $slot['mulai'] }}–{{ $slot['selesai'] }}</span>
                @empty
                    <span class="muted">Tidak ada slot kosong</span>
                @endforelse
            </td>
        </tr>
    @endforeach
</tbody></table>
@endsection
