@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-dark text-white text-center">
            <h4>🛒 Keranjang Belanja</h4>
        </div>

        <div class="card-body">

            @if ($products->isNotEmpty())

            @php $total = 0; @endphp

            <table class="table table-bordered text-center">
                <thead class="table-secondary">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach($products as $item)

                    @php
                        $price = $item->product->final_price;
                        $subtotal = $price * $item->jumlah;
                        $total += $subtotal;
                    @endphp

                    <tr>
                        <!-- NAMA -->
                        <td>{{ $item->product->nama }}</td>

                        <!-- HARGA -->
                        <td>
                            @if ($item->product->discount)
                                <del class="text-muted">
                                    Rp {{ number_format($item->product->harga,0,',','.') }}
                                </del><br>

                                <span class="text-danger fw-bold">
                                    Rp {{ number_format($item->product->final_price,0,',','.') }}
                                </span>

                                <span class="badge bg-danger">
                                    -{{ $item->product->discount->percentage }}%
                                </span>
                            @else
                                Rp {{ number_format($item->product->harga,0,',','.') }}
                            @endif
                        </td>

                        <!-- JUMLAH -->
                        <td>
                            <div class="d-flex justify-content-center align-items-center">

                                <a href="/cart/minus/{{ $item->id }}" class="btn btn-sm btn-outline-secondary">-</a>

                                <form action="/cart/update/{{ $item->id }}" method="POST" class="mx-2">
                                    @csrf
                                    <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1"
                                        class="form-control text-center" style="width: 70px;"
                                        onchange="this.form.submit()">
                                </form>

                                <a href="/cart/plus/{{ $item->id }}" class="btn btn-sm btn-outline-secondary">+</a>

                            </div>
                        </td>

                        <!-- SUBTOTAL -->
                        <td>
                            Rp {{ number_format($subtotal,0,',','.') }}
                        </td>

                        <!-- AKSI -->
                        <td>
                            <a href="/cart/remove/{{ $item->id }}" class="btn btn-danger btn-sm">
                                ❌ Hapus
                            </a>
                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>

            <!-- TOTAL -->
            <div class="text-end">
                <h5 class="fw-bold">
                    Total: Rp {{ number_format($total,0,',','.') }}
                </h5>
            </div>

            <!-- BUTTON -->
            <div class="mt-4 d-flex justify-content-between">
                <a href="/" class="btn btn-secondary">
                    ⬅️ Lanjut Belanja
                </a>

                <a href="/checkout" class="btn btn-success">
                    ➡️ Checkout
                </a>
            </div>

            @else
            <div class="text-center">
                <h5>Keranjang kosong 😢</h5>
                <a href="/" class="btn btn-primary mt-3">
                    Belanja Sekarang
                </a>
            </div>
            @endif

        </div>
    </div>

</div>

@endsection