@extends('admin.rooms.layout')

@section('title', 'Detail Jadwal Rutin')

@section('content')
<div class="actions"><h1>Detail jadwal rutin</h1><a class="button" href="{{ route('admin.schedules.edit', $schedule) }}">Ubah jadwal</a></div>
<p><strong>Ruangan:</strong> {{ $schedule->room->code }} — {{ $schedule->room->name }}</p>
<p><strong>Hari:</strong> {{ $schedule->hari }}</p>
<p><strong>Waktu:</strong> {{ substr($schedule->jam_mulai, 0, 5) }}–{{ substr($schedule->jam_selesai, 0, 5) }}</p>
<p><strong>Jadwal:</strong> {{ $schedule->mata_kuliah ?: $schedule->kegiatan }}</p>
<p><a href="{{ route('admin.schedules.index') }}">Kembali ke jadwal</a></p>
@endsection
