@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h3 class="mb-4 fw-bold text-primary">🧾 Riwayat Pesanan Saya</h3>

    @forelse($orders as $order)
    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 15px;">

        <!-- HEADER -->
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

            <div>
                <h6 class="mb-1 fw-bold">🆔 Order #{{ $order->id }}</h6>
                <small class="text-muted">
                    {{ $order->created_at->format('d M Y, H:i') }}
                </small>
            </div>

            <!-- STATUS -->
            <span class="badge px-3 py-2
                @if($order->status == 'pending') bg-warning text-dark
                @elseif($order->status == 'paid') bg-success
                @elseif($order->status == 'shipped') bg-info text-dark
                @elseif($order->status == 'completed') bg-dark
                @endif
            ">
                {{ strtoupper($order->status) }}
            </span>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <!-- LIST PRODUK -->
            <ul class="list-group list-group-flush mb-3">
                @foreach($order->items as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="mb-1 fw-bold">{{ $order->nama }}</h6>
                        <span class="fw-semibold">{{ $item->nama_produk }}</span><br>
                        <small class="text-muted">
                            {{ $item->jumlah }} x Rp {{ number_format($item->harga,0,',','.') }}
                        </small>
                    </div>

                    <strong class="text-success">
                        Rp {{ number_format($item->jumlah * $item->harga,0,',','.') }}
                    </strong>

                </li>
                @endforeach
            </ul>

            <!-- TOTAL + BUTTON -->
            <div class="d-flex justify-content-between align-items-center">

                <h5 class="fw-bold text-dark mb-0">
                    Total: Rp {{ number_format($order->total,0,',','.') }}
                </h5>

                <a href="/invoice/{{ $order->id }}" class="btn btn-success btn-sm px-3">
                    📄 Invoice
                </a>

            </div>

        </div>

    </div>
    @empty

    <!-- EMPTY STATE -->
    <div class="text-center mt-5">
        <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" width="120" class="mb-3">

        <h5 class="fw-bold">Belum ada pesanan 😢</h5>
        <p class="text-muted">Yuk mulai belanja sekarang!</p>

        <a href="/" class="btn btn-primary mt-2 px-4">
            🛍️ Belanja Sekarang
        </a>
    </div>

    @endforelse

</div>

@endsection