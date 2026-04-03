<!DOCTYPE html>
<html>

<head>
    <title>Bukti Pembayaran</title>
    <style>
    body {
        font-family: sans-serif;
        font-size: 14px;
    }

    .container {
        border: 1px solid #000;
        padding: 20px;
    }

    h2 {
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    table,
    th,
    td {
        border: 1px solid black;
    }

    th,
    td {
        padding: 8px;
        text-align: center;
    }

    .total {
        text-align: right;
        margin-top: 10px;
    }
    </style>
</head>

<body>

    <div class="container">

        <h2>Bukti Pembayaran</h2>

        <p><strong>Nama:</strong> {{ $order->user->name }}</p>
        <p><strong>Metode:</strong> {{ $order->user->method }}</p>
        <p><strong>Tanggal:</strong>{{ $order->created_at->format('d-m-Y') }}</p>

        <hr>

        <table>
            <thead>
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
                    <td class="text-start">{{ $item->nama_produk }}</td>
                    <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td class="fw-bold text-success">
                        Rp {{ number_format($item->harga * $item->jumlah,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row justify-content-end mt-4">
            <div class="col-md-5">

                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Subtotal</span>
                        <strong>Rp {{ number_format($order->total - $order->ongkir,0,',','.') }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Ongkir 🚚</span>
                        <strong>Rp {{ number_format($order->ongkir,0,',','.') }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <span class="fw-bold">Total Bayar</span>
                        <strong class="text-success fs-5">
                            Rp {{ number_format($order->total,0,',','.') }}
                        </strong>
                    </li>
                </ul>

            </div>
        </div>

        <div class="total">
            <h3>Total: Rp {{ number_format($order->total,0,',','.') }}</h3>
        </div>

    </div>

</body>

</html>