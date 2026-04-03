@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-primary fw-bold">✏️ Edit Kategori</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('category.update', $category->id) }}" method="POST"
        class="card p-4 shadow-sm bg-light rounded">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama Kategori:</label>
            <input type="text" class="form-control" id="nama" name="nama" value="{{ $category->nama }}" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-bold">Update Kategori</button>
        <a href="{{ route('category.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
    </form>
</div>
@endsection