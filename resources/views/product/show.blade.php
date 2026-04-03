@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 mb-4">
            <img src="{{ asset('storage/'.$product->gambar) }}" class="rounded shadow img-fluid"
                alt="{{ $product->nama }}" style="height: 300px; width: 100%; object-fit: cover;">
        </div>

        <div class=" col-md-6">
            <h2 class="fw-bold">{{ $product->nama }}</h2>
            <p class="text-success fw-bold mb-2">Rp {{ number_format($product->harga,0,',','.') }}</p>
            <p class="text-muted mb-3">Deskripsi: {{ $product->deskripsi }}</p>
            <p class="text-muted mb-3">Stok: {{ $product->jumlah }}</p>

            @if($product->jumlah > 0)
            <form action="{{ route('product.addToCart', $product->id) }}" method="POST">
                @csrf
                <label for="jumlah" class="form-label">Jumlah</label>
                <button type="submit" class="btn btn-primary w-100 fw-bold">🛒 Tambah ke Keranjang</button>
            </form>
            @else
            <button class="btn btn-secondary w-100 fw-bold" disabled>Stok Habis</button>
            @endif

            <a href="{{ "/" }}" class="btn btn-outline-secondary mt-3 w-100">⬅️ Kembali</a>
        </div>
    </div>
</div>
@endsection