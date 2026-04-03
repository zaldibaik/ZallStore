@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">✏️ Edit Discount</h3>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('discount.update', $discount->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Discount</label>
                    <input type="text" name="name"
                           value="{{ $discount->name }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Persentase (%)</label>
                    <input type="number" name="percentage"
                           value="{{ $discount->percentage }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date"
                           value="{{ $discount->start_date }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date"
                           value="{{ $discount->end_date }}"
                           class="form-control" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('discount.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection