@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4 text-primary fw-bold">➕ Tambah Produk</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data"
            class="card p-4 shadow-sm bg-light rounded">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label fw-semibold">Nama Produk:</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama produk"
                    required>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label fw-semibold">Tambah Stok:</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" required>
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label fw-semibold">Harga:</label>
                <input type="number" class="form-control" id="harga" name="harga" placeholder="Masukkan harga produk"
                    required>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label fw-semibold">Kategori Produk:</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Discount</label>
                <select name="discount_id" class="form-control">
                    <option value="">-- Tanpa Discount --</option>
                    @foreach ($discounts as $discount)
                        <option value="{{ $discount->id }}">
                            {{ $discount->name }} ({{ $discount->percentage }}%)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label fw-semibold">Upload Gambar Produk:</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Simpan Produk</button>
        </form>
    </div>
@endsection
