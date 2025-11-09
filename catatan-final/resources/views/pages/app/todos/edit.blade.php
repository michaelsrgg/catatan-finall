@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            {{-- 🔹 Header Halaman --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold text-primary m-0">
                    <i class="bi bi-pencil-square"></i> Edit Catatan
                </h3>
                <a href="{{ route('app.todo.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            {{-- 🔹 Form Edit --}}
            <form action="{{ route('app.todo.update', $todo->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        class="form-control @error('title') is-invalid @enderror" 
                        value="{{ old('title', $todo->title) }}" 
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea 
                        name="description" 
                        id="description" 
                        class="form-control @error('description') is-invalid @enderror" 
                        rows="4"
                    >{{ old('description', $todo->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Cover Sekarang --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Cover Saat Ini</label><br>
                    @if ($todo->cover && file_exists(storage_path('app/public/' . $todo->cover)))
                        <img src="{{ asset('storage/' . $todo->cover) }}" 
                             alt="cover" 
                             width="150" 
                             class="rounded shadow-sm border mb-2">
                    @else
                        <p class="text-muted fst-italic">Tidak ada cover</p>
                    @endif
                </div>

                {{-- Upload Cover Baru --}}
                <div class="mb-4">
                    <label for="cover" class="form-label fw-semibold">Upload Cover Baru (opsional)</label>
                    <input 
                        type="file" 
                        name="cover" 
                        id="cover" 
                        class="form-control @error('cover') is-invalid @enderror" 
                        accept="image/*"
                    >
                    @error('cover')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('app.todo.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
