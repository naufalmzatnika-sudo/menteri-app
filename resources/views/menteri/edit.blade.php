@extends('layouts.app')

@section('title', 'Edit Menteri')

@section('content')
<h3>Edit Menteri</h3>
<form action="{{ route('menteri.update', $menteri) }}" method="POST">
    @method('PUT')
    @include('menteri._form')
</form>
@endsection