@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="p-5 mb-4 bg-light border rounded-3 text-center">
    <h1 class="display-5 fw-bold">Aplikasi Data Menteri Indonesia</h1>
    <p class="lead">
        Praktikum Cloud Computing: Laravel di AWS dengan Nginx, PHP, dan MySQL.
    </p>
    <p>Saat ini tercatat <strong>{{ $total }}</strong> menteri dalam basis data.</p>
    <a href="{{ route('menteri.index') }}" class="btn btn-primary btn-lg">
        Lihat Data Menteri
    </a>
</div>
@endsection