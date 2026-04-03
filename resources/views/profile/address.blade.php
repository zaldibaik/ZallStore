@extends('layouts.app')

@section('content')
    <div class="container mt-5">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white rounded-top-4">
                <h4 class="mb-0">📍 Alamat Saya</h4>
            </div>

            <div class="card-body">

                {{-- ALERT --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <!-- FORM TAMBAH -->
                <div class="mb-4 p-3 bg-light rounded-3">
                    <h6 class="mb-3 text-muted">Tambah Alamat Baru</h6>

                    <form action="/profile/address" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type="text" name="nama_penerima" class="form-control" placeholder="Nama Penerima"
                                    required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" name="phone" class="form-control" placeholder="No HP" required>
                            </div>
                        </div>

                        <div class="mb-2">
                            <textarea name="alamat" class="form-control" placeholder="Alamat Lengkap" rows="2" required></textarea>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-success px-4">➕ Tambah</button>
                            <a href="/profile" class="btn btn-primary">👤 Profil</a>
                            <a href="/checkout" class="btn btn-primary">checkout</a>
                        </div>
                    </form>
                </div>

                <hr>

                <!-- LIST ALAMAT -->
                @forelse($addresses as $item)
                    <div class="card mb-3 shadow-sm border-0 rounded-3">

                        <div class="card-body">
                            <h5 class="fw-bold">{{ $item->nama_penerima }}</h5>
                            <p class="mb-1 text-muted">📞 {{ $item->phone }}</p>
                            <p class="mb-2">📍 {{ $item->alamat }}</p>

                            <!-- EDIT -->
                            <form action="/profile/address/{{ $item->id }}" method="POST" class="mt-2">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-4 mb-1">
                                        <input type="text" name="nama_penerima" value="{{ $item->nama_penerima }}"
                                            class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" name="phone" value="{{ $item->phone }}"
                                            class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <textarea name="alamat" class="form-control" required>{{ $item->alamat }}</textarea>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-warning btn-sm">✏️ Update</button>
                                </div>
                            </form>

                            <!-- DELETE -->
                            <form action="/profile/address/{{ $item->id }}" method="POST" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑️ Hapus</button>
                            </form>

                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted">
                        <p>Belum ada alamat 😢</p>
                    </div>
                @endforelse

            </div>
        </div>

    </div>
@endsection
