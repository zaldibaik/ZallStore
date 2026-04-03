@extends('layouts.app')

@section('content')
    <div class="container mt-5">

        <div class="card shadow-lg">
            <div class="card-header bg-success text-white text-center">
                <h4>🧾 Checkout</h4>
            </div>

            <div class="card-body">

                <form action="/payment" method="POST">
                    @csrf

                    <!-- DATA USER -->
                    <div class="mb-3">
                        <label class="form-label">Data Pembeli</label>

                        <div class="d-flex gap-2">
                            <!-- SELECT -->
                            <select name="address_id" class="form-select" required>
                                <option value="">-- Pilih Alamat --</option>
                                @foreach (auth()->user()->addresses as $address)
                                    <option value="{{ $address->id }}">
                                        {{ $address->nama_penerima }} |
                                        {{ $address->phone }} |
                                        {{ $address->alamat }}
                                    </option>
                                @endforeach
                            </select>

                            <!-- BUTTON -->
                            <a href="{{ url('/profile/address') }}" class="btn btn-success">
                                Tambah alamat
                            </a>
                        </div>
                    </div>

                    <!-- 🔥 LIST PRODUK -->
                    <table class="table table-bordered text-center">
                        <thead class="table-secondary">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>

                            @php
                                $subtotalAll = 0;
                                $hemat = 0;
                            @endphp

                            @foreach ($cart as $item)
                                @php
                                    $price = $item->product->final_price;
                                    $subtotal = $price * $item->jumlah;
                                    $subtotalAll += $subtotal;

                                    $hemat += ($item->product->harga - $item->product->final_price) * $item->jumlah;
                                @endphp

                                <tr>
                                    <td>{{ $item->product->nama }}</td>

                                    <td>
                                        @if ($item->product->discount)
                                            <del>Rp {{ number_format($item->product->harga, 0, ',', '.') }}</del><br>

                                            <span class="text-danger fw-bold">
                                                Rp {{ number_format($item->product->final_price, 0, ',', '.') }}
                                            </span>

                                            <span class="badge bg-danger">
                                                -{{ $item->product->discount->percentage }}%
                                            </span>
                                        @else
                                            Rp {{ number_format($item->product->harga, 0, ',', '.') }}
                                        @endif
                                    </td>

                                    <td>{{ $item->jumlah }}</td>

                                    <td>
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>

                    <!-- 💰 RINGKASAN -->
                    <div class="text-end">
                        <p>Subtotal: Rp {{ number_format($subtotalAll, 0, ',', '.') }}</p>

                        <p class="text-success">
                            Hemat: Rp {{ number_format($hemat, 0, ',', '.') }}
                        </p>

                        <p>Ongkir: Rp 10.000</p>

                        <h5 class="fw-bold">
                            Total: Rp {{ number_format($subtotalAll + 10000, 0, ',', '.') }}
                        </h5>
                    </div>

                    <hr>

                    <!-- PEMBAYARAN -->
                    <h5 class="mb-3">💳 Pembayaran</h5>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="method" id="method" class="form-select" onchange="toggleCard()">
                            <option value="bank">🏦 Transfer Bank</option>
                            <option value="ewallet">📱 DANA / OVO</option>
                            <option value="card">💳 Credit Card</option>
                        </select>
                    </div>

                    <!-- CREDIT CARD -->
                    <div id="cardForm" style="display:none;" class="border p-3 rounded bg-light">

                        <h6 class="mb-3">💳 Detail Kartu</h6>

                        <input type="text" name="card_number" class="form-control mb-2" placeholder="Nomor Kartu">
                        <input type="text" name="card_name" class="form-control mb-2" placeholder="Nama Pemilik">

                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="expired" class="form-control" placeholder="MM/YY">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="cvv" class="form-control" placeholder="CVV">
                            </div>
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary">
                            💰 Bayar Sekarang
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        function toggleCard() {
            let method = document.getElementById('method').value;
            let cardForm = document.getElementById('cardForm');

            cardForm.style.display = (method === 'card') ? 'block' : 'none';
        }
    </script>
@endsection
