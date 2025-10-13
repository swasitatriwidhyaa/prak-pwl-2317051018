@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Buat Mata Kuliah Baru</h1>

    <form action="{{ route('matakuliah.update', $mk->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_mk" class="form-label">Nama Mata Kuliah:</label><br>
            <input type="text" id="nama_mk" name="nama_mk" class="form-control" value="{{ $mk->nama_mk }}" required><br><br>
        </div>

        <div class="mb-3">
            <label for="sks" class="form-label">SKS:</label><br>
            <input type="number" id="sks" name="sks" class="form-control" value="{{ $mk->sks }}"required><br><br>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection