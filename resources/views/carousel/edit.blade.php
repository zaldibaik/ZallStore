@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Edit Carousel</h2>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- Menampilkan error validasi --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('carousel.update', $carousel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- Method PUT untuk update --}}

        <div class="mb-3">
            <label for="image" class="form-label">Gambar Carousel</label><br>
            @if($carousel->gambar)
            <img src="{{ asset('storage/'.$carousel->gambar) }}" alt="Carousel" class="img-thumbnail mb-2"
                style="max-width: 300px;">
            @endif
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>

        <button type="submit" class="btn btn-primary">Update Gambar</button>
        <a href="{{ route('carousel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection