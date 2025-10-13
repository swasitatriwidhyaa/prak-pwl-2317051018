@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Mata Kuliah</h1>


    @if (session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>

    <script>
        // Hapus notifikasi otomatis setelah 3 detik
        setTimeout(() => {
            const alertBox = document.getElementById('success-alert');
            if (alertBox) {
                alertBox.style.transition = "opacity 0.3s ease";
                alertBox.style.opacity = "0";
                setTimeout(() => alertBox.remove(), 500); // Hapus dari DOM setelah fade-out
            }
        }, 3000);
    </script>
    @endif

    <a href="{{ route('matakuliah.create') }}" class="btn btn-success mb-3">
        Tambah Mata Kuliah Baru
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <td>ID</td>
                <td>Nama Mata Kuliah</td>
                <td>SKS</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($mks as $mk)
                <tr>
                    <td>{{ $mk->id }}</td>
                    <td>{{ $mk->nama_mk }}</td>
                    <td>{{ $mk->sks }}</td>
                    <td>
                        <a href="{{ route('matakuliah.edit', $mk->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm">Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
