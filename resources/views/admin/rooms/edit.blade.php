@extends('admin.rooms.layout')

@section('title', 'Ubah Ruangan')

@section('content')
<h1>Ubah ruangan: {{ $room->name }}</h1>
@include('admin.rooms._form')
@endsection
