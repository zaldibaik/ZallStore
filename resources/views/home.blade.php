@extends('layouts.app')

@section('content')
    <div class="container mt-5">

        {{-- Alert --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Carousel --}}
        @if ($carousels->count())
            <div id="carouselExample" class="carousel slide mb-5 shadow rounded" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($carousels as $key => $carousel)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $carousel->image) }}" class="d-block w-100"
                                style="height: 400px; object-fit: cover;">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Tombol Keranjang --}}
        <div class="mb-4">
            @auth
                <a href="/cart" class="btn btn-primary">🛒 Keranjang</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">🛒 Keranjang</a>
            @endauth
        </div>

        {{-- Produk per kategori --}}
        @foreach ($categories as $category)
            <h4 class="mb-3 text-primary fw-bold mt-4">{{ $category->nama }}</h4>

            <div class="row">
                @php
                    $productsInCategory = $products->where('category_id', $category->id);
                @endphp

                @forelse($productsInCategory as $item)
                    <div class="col-md-4 mb-4">

                        <div class="card h-100 shadow-sm border-0">

                            <a href="{{ route('product.show', $item->id) }}">
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top"
                                    style="height: 200px; object-fit: cover;">
                            </a>

                            <div class="card-body d-flex flex-column">

                                <h5 class="fw-bold">{{ $item->nama }}</h5>

                                {{-- DISCOUNT --}}
                                @if ($item->discount)
                                    <p class="mb-2">
                                        <del class="text-muted">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </del><br>

                                        <span class="text-danger fw-bold">
                                            Rp {{ number_format($item->final_price, 0, ',', '.') }}
                                        </span>

                                        <span class="badge bg-danger">
                                            -{{ $item->discount->percentage }}%
                                        </span>
                                    </p>
                                @else
                                    <p class="text-success fw-bold mb-2">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </p>
                                @endif

                                <p class="text-muted">Stok: {{ $item->jumlah }}</p>

                                {{-- BUTTON --}}
                                <div class="mt-auto">
                                    @if ($item->jumlah > 0)
                                        @auth
                                            <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-primary w-100 mb-2">
                                                    🛒 Tambah ke Keranjang
                                                </button>
                                            </form>

                                            <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="redirect" value="cart">
                                                <button class="btn btn-success w-100">
                                                    ⚡ Beli Sekarang
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                                Beli
                                            </a>
                                        @endauth
                                    @else
                                        <button class="btn btn-secondary w-100" disabled>
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>

                            </div>
                        </div>

                    </div>
                @empty
                    <p class="text-muted">Belum ada produk untuk kategori ini.</p>
                @endforelse
            </div>
        @endforeach

    </div>
@endsection
