@extends('layouts.app')

@section('title', 'Data Menteri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Menteri Indonesia</h3>
    <a href="{{ route('menteri.create') }}" class="btn btn-primary">
        + Tambah Menteri
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tanggal Lahir</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($menteris as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->tanggal_lahir->format('d-m-Y') }}</td>
                <td>{{ $m->jabatan }}</td>
                <td>
                    <a href="{{ route('menteri.edit', $m) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('menteri.destroy', $m) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada data.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection