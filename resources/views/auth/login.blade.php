@extends('layouts.app')

@section('content')

<div class="container mt-5" style="max-width:500px;">

    <div class="card shadow">
        <div style="background:#007bff;" class="card-header text-white text-center">
            <h4>🔐 Login</h4>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    @error('email')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember -->
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <!-- Button -->
                <div class="d-grid">
                    <button style="background:#007bff;" type="submit" class="btn text-white">
                        🚀 Login
                    </button>
                </div>
                <p class="mt-2">Atau login dengan</p>
                <div class="mt-2 #34a853d-flex justify-content-cente">
                    <a href="{{ url('/auth/google') }}" class="btn btn-outline w-20">
                        <div class="google-logo fw-bold ">
                            <span style="color: #4285f4;">G</span>
                            <span style="color: #ea4335;">o</span>
                            <span style="color: #fbbc05;">o</span>
                            <span style="color: #4285f4;">g</span>
                            <span style="color: #34a853;">l</span>
                            <span style="color: #ea4335;">e</span>
                        </div>

                    </a>
                </div>

                <!-- Register -->
                <div class="text-center mt-3">
                    <a href="{{ route('register') }}">
                        Belum punya akun? Register
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection