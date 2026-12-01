@extends('layouts.app')

@section('title', 'Tambah Menteri')

@section('content')
<h3>Tambah Menteri</h3>
<form action="{{ route('menteri.store') }}" method="POST">
    @include('menteri._form')
</form>
@endsection