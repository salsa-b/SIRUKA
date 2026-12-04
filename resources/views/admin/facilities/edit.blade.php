@extends('admin.rooms.layout')

@section('title', 'Ubah Fasilitas')

@section('content')
<h1>Ubah fasilitas: {{ $facility->name }}</h1>
@include('admin.facilities._form')
@endsection
