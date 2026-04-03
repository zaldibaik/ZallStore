@extends('layouts.app')

@section('content')
    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-primary fw-bold">📦 Management Produk</h3>
            <a href="{{ route('product.create') }}" class="btn btn-success">
                ➕ Tambah Produk
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Diskon</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $item)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $item->gambar) }}" width="100" alt="{{ $item->nama }}">
                            </td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->category->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($item->discount)
                                    {{ $item->discount->name }} ({{ $item->discount->percentage }}%)
                                @else
                                    <span class="text-muted">Tanpa Diskon</span>
                                @endif
                            </td>
                            <td>{{ $item->jumlah ?? 0 }}</td>
                            <td>
                                <a href="/product/{{ $item->id }}/edit" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('product.destroy', $item->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
@endsection
