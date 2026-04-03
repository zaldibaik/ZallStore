@extends('layouts.app')

@section('content')

<div class="container d-flex justify-content-center align-items-center" style="height: 90vh;">

    <div class="card text-center shadow-lg border-0 p-5" style="width: 420px; border-radius: 20px;">

        <!-- Icon Animasi -->
        <div id="iconBox">
            <div class="spinner-border text-primary mb-4" style="width: 4rem; height: 4rem;"></div>
        </div>

        <!-- Title -->
        <h4 class="fw-bold mb-2" id="statusText">Memproses Pembayaran...</h4>
        <p class="text-muted mb-4">Mohon tunggu, transaksi sedang diproses</p>

        <!-- Progress Bar -->
        <div class="progress mb-3" style="height: 10px; border-radius: 10px;">
            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                style="width: 0%">
            </div>
        </div>

        <!-- Step Status -->
        <div class="text-start small">
            <p id="step1" class="text-primary fw-bold">✔ Menghubungkan ke server...</p>
            <p id="step2" class="text-muted">⏳ Memverifikasi pembayaran...</p>
            <p id="step3" class="text-muted">⏳ Menyelesaikan transaksi...</p>
        </div>

    </div>

</div>

<script>
let progress = 0;
let progressBar = document.getElementById('progressBar');

// animasi progress
let interval = setInterval(() => {
    progress += 10;
    progressBar.style.width = progress + '%';

    // step animation
    if (progress >= 30) {
        document.getElementById('step2').classList.remove('text-muted');
        document.getElementById('step2').classList.add('text-primary', 'fw-bold');
    }

    if (progress >= 70) {
        document.getElementById('step3').classList.remove('text-muted');
        document.getElementById('step3').classList.add('text-primary', 'fw-bold');
    }

    // selesai
    if (progress >= 100) {
        clearInterval(interval);

        document.getElementById('statusText').innerText = "Pembayaran Berhasil 🎉";

        document.getElementById('iconBox').innerHTML = `
            <div class="text-success mb-3" style="font-size: 60px;">
                ✔
            </div>
        `;

        progressBar.classList.remove('bg-primary');
        progressBar.classList.add('bg-success');

        setTimeout(() => {
            window.location.href = "/invoice/{{ $id }}";
        }, 1500);
    }

}, 400);
</script>

@endsection