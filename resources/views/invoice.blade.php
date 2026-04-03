@extends('layouts.app')

@section('content')

<style>
/* 🔥 Animasi masuk */
.fade-in {
    animation: fadeIn 0.6s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hover effect card */
.invoice-card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
}

/* Hover table */
.table tbody tr:hover {
    background-color: #f8f9fa;
    transition: 0.2s;
}
</style>

@if(session('success'))
<div class="alert alert-success text-center shadow-sm fade-in">
    ✅ {{ session('success') }}
</div>
@endif

<div class="container mt-5 fade-in">

    <div class="card shadow border-0 invoice-card" style="border-radius: 15px; overflow: hidden;">

        <!-- HEADER -->
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold">🧾 Invoice Pembayaran</h4>
                <small>#INV-{{ $order->id }}</small>
            </div>
            <div class="text-end">
                <small>{{ $order->created_at->format('d M Y, H:i') }}</small>
            </div>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <!-- INFO USER -->
            <div class="mb-4 p-3 rounded bg-light shadow-sm">
                <p class="mb-1"><strong>👤 Nama:</strong> {{ $order->user->name }}</p>
                <p class="mb-0">
                    <strong>Status:</strong> 
                    <span class="badge bg-success">{{ strtoupper($order->status) }}</span>
                </p>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td class="text-start fw-semibold">
                                {{ $item->nama_produk }}
                            </td>

                            <td>
                                {{-- 🔥 tampilkan diskon --}}
                                @if($item->harga_asli && $item->harga_asli > $item->harga)
                                    <del class="text-muted">
                                        Rp {{ number_format($item->harga_asli,0,',','.') }}
                                    </del><br>

                                    <span class="text-danger fw-bold">
                                        Rp {{ number_format($item->harga,0,',','.') }}
                                    </span>
                                @else
                                    Rp {{ number_format($item->harga,0,',','.') }}
                                @endif
                            </td>

                            <td>{{ $item->jumlah }}</td>

                            <td class="fw-bold text-success">
                                Rp {{ number_format($item->harga * $item->jumlah,0,',','.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- TOTAL SECTION -->
            <div class="row justify-content-end mt-4">
                <div class="col-md-5">

                    <ul class="list-group shadow-sm">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong>
                                Rp {{ number_format($order->total - $order->ongkir,0,',','.') }}
                            </strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span>Ongkir 🚚</span>
                            <strong>
                                Rp {{ number_format($order->ongkir,0,',','.') }}
                            </strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between bg-light">
                            <span class="fw-bold">Total Bayar</span>
                            <strong class="text-success fs-4">
                                Rp {{ number_format($order->total,0,',','.') }}
                            </strong>
                        </li>
                    </ul>

                </div>
            </div>

            <!-- BUTTON -->
            <div class="d-flex justify-content-between mt-5">

                <a href="/" class="btn btn-outline-primary px-4 shadow-sm">
                    🏠 Kembali
                </a>

                <a href="/invoice/pdf/{{ $order->id }}" class="btn btn-danger px-4 shadow-sm">
                    ⬇️ Download PDF
                </a>

            </div>

        </div>

    </div>

</div>

@endsection