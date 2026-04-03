@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Profile</h4>
        </div>
        <div class="card-body text-center">
            <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="card-img-top"
                alt="{{ Auth::user()->photo }}" style="height: 200px; object-fit: cover;">
            <h5></h5>
        </div>
        <div class="card-body text-center">
            <h5 class="mb-3">Selamat datang 👋 <br></br> {{ Auth::user()->name }}</h5>
            <p>email: {{ Auth::user()->email }}</p>
            <div class="card-body">
                @foreach($addresses as $item) <div class="card mb-3 p-3">

                    <h5> {{ $item->nama_penerima }}</h5>
                    <p>HP: {{ $item->phone }}</p>
                    <p>Alamat: {{ $item->alamat }}</p>
                </div>
                @endforeach
                <a href="/profile/address" class="btn btn-primary mt-3">
                    Tambah Alamat
                </a>
            </div>

            <a href="/" class="btn btn-success mt-3">
                🏠 Ke Home
            </a>
        </div>
        <tr>
            <td></td>
        </tr>
    </div>

</div>

@endsection