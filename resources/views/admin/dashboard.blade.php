@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h3 class="mb-4 fw-bold">📊 Dashboard Admin</h3>

    <!-- CARD STATISTIK -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h6>Total User</h6>
                    <h2>{{ $totalUser }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h6>Total Order</h6>
                    <h2>{{ $totalOrder }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-dark shadow">
                <div class="card-body">
                    <h6>Total Pendapatan</h6>
                    <h2>Rp {{ number_format($totalPendapatan,0,',','.') }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="card mt-4 shadow">
        <div class="card-body">
            <h5 class="mb-3">📈 Grafik Order</h5>
            <canvas id="chart"></canvas>
        </div>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const labels = @json($orders->pluck('tanggal'));
    const data = @json($orders->pluck('total'));

    const ctx = document.getElementById('chart');

    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Order',
                    data: data,
                    borderWidth: 2
                }]
            }
        });
    }

});
</script>

@endsection