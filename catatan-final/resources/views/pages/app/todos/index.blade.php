@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Daftar Catatan</h3>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <form action="{{ route('app.todo.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 mb-4">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" placeholder="Judul catatan" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" placeholder="Isi catatan..."></textarea>
        </div>

        <div class="mb-3">
            <label>Upload Cover (opsional)</label>
            <input type="file" name="cover" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Tambah Catatan</button>
    </form>

    <hr>

    <div class="row">
        @foreach($todos as $todo)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                @if($todo->cover)
                    <img src="{{ asset('storage/' . $todo->cover) }}" class="card-img-top" alt="cover" style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5>{{ $todo->title }}</h5>
                    <p>{{ $todo->description }}</p>

                    <a href="{{ route('app.todo.edit', $todo->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('app.todo.destroy', $todo->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus catatan ini?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
