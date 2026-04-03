@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>🎟️ Data Discount</h3>
        <a href="{{ route('discount.create') }}" class="btn btn-primary">
            + Tambah Discount
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>Diskon</th>
                        <th>Periode</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($discounts as $discount)
                    <tr>
                        <td>{{ $discount->name }}</td>

                        <td>
                            <span class="badge bg-danger">
                                -{{ $discount->percentage }}%
                            </span>
                        </td>

                        <td>
                            <small>
                                {{ $discount->start_date }} <br>
                                s/d {{ $discount->end_date }}
                            </small>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('discount.edit', $discount->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('discount.destroy', $discount->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                    @if($discounts->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada data discount
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection