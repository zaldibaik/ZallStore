@extends('layouts.app')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container mt-5">
        <h3 class="mb-4 fw-bold text-primary">✏️ Edit Produk</h3>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data"
            class="card p-4 shadow-sm bg-light rounded">
            @csrf
            @method('PUT')

            <!-- NAMA -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $product->nama) }}"
                    required>
            </div>

            <!-- HARGA -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga', $product->harga) }}"
                    required>
            </div>

            <!-- JUMLAH -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $product->jumlah) }}"
                    required>
            </div>

            <!-- KATEGORI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Discount</label>
                <select name="discount_id" class="form-control">
                    <option value="">-- Tanpa Discount --</option>

                    @foreach ($discounts as $item)
                        <option value="{{ $item->id }}" {{ $product->discount_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }} ({{ $item->percentage }}%)
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- GAMBAR LAMA -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Saat Ini</label><br>
                <img src="{{ asset('storage/' . $product->gambar) }}" width="120" class="rounded shadow">
            </div>

            <!-- UPDATE GAMBAR -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Ganti Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
            </div>

            <!-- BUTTON -->
            <button class="btn btn-success w-100 fw-bold">
                ✅ Update Produk
            </button>

        </form>
    </div>
@endsection
