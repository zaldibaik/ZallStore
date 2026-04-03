@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">Daftar Carousel</h3>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <a href="{{ route('carousel.create') }}" class="btn btn-primary mb-3">Tambah Gambar</a>

    <div class="row">
        @php
        $carousels = \App\Models\Carousel::all();
        @endphp
        @forelse($carousels as $carousel)
        <div class="col-md-3 mb-3">
            <div class="card">
                <img class="card-img-top" src="{{ asset('storage/'.$carousel->image) }}" alt="Carousel Image"
                    style="height: 200px; object-fit: cover;">
                <div class="card-body text-center">
                    <a href="{{ route('carousel.edit', $carousel->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('carousel.destroy', $carousel->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin ingin menghapus gambar ini?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada gambar carousel.</p>
        @endforelse
    </div>
</div>
@endsection