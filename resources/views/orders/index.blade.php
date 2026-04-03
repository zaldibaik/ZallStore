@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">📦 Data Pembelian</h4>
        </div>

        <div class="card-body">

            @foreach($orders as $order)
            <div class="card mb-4 shadow-sm border-0">

                <!-- HEADER ORDER -->
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <div>
                        👤 <strong>{{ $order->user->name }}</strong><br>
                        💰 Total: Rp {{ number_format($order->total,0,',','.') }}
                    </div>

                    <!-- STATUS BADGE -->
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
                    <ul class="list-group mb-3">
                        @foreach($order->items as $item)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>
                                {{ $item->nama_produk }}
                                <small class="text-muted">
                                    ({{ $item->jumlah }} x Rp {{ number_format($item->harga,0,',','.') }})
                                </small>
                            </span>
                            <strong>
                                Rp {{ number_format($item->jumlah * $item->harga,0,',','.') }}
                            </strong>
                        </li>
                        @endforeach
                    </ul>
                    <ul>
                        <p>
                            {{ $item->alamat }}
                        </p>

                    </ul>

                    <!-- STATUS TEXT -->
                    <p class="fw-bold mb-3">
                        @if($order->status == 'pending')
                        ⏳ Menunggu Pembayaran
                        @elseif($order->status == 'paid')
                        💰 Sudah Dibayar
                        @elseif($order->status == 'shipped')
                        🚚 Sedang Dikirim
                        @elseif($order->status == 'completed')
                        ✅ Pesanan Selesai
                        @endif
                    </p>

                    <!-- ACTION -->
                    <div class="d-flex gap-2 flex-wrap">

                        <!-- UPDATE STATUS -->
                        <form action="/orders/{{ $order->id }}/status" method="POST">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="form-select">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped
                                </option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                    Completed</option>
                            </select>
                        </form>

                        <!-- DELETE -->
                        <form action="/orders/{{ $order->id }}" method="POST"
                            onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger">
                                ❌ Hapus
                            </button>
                        </form>

                    </div>

                </div>
            </div>
            @endforeach

        </div>
    </div>

</div>

@endsection