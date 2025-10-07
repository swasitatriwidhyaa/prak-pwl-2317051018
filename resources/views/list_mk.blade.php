@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Mata Kuliah</h1>

    <a href="{{ route('matakuliah.create') }}" class="btn btn-success mb-3">
        Tambah Mata Kuliah Baru
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mks as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td>{{ $m->nama_mk }}</td>
                    <td>{{ $m->sks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
