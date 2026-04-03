@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">Tambah Gambar Carousel</h3>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('carousel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="image" class="form-label">Pilih Gambar</label>
            <input type="file" name="image" id="image" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload Gambar</button>
        <a href="{{ route('carousel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection