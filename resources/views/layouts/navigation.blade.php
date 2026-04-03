<link rel="stylesheet" href="{{ asset('css/app.css') }}">

<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container-fluid">

        <!-- BRAND -->
        <a class="navbar-brand fw-bold" href="/">ZallStore</a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">

            <!-- MENU KIRI -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="/about">About</a>
                </li>

                @auth
                    {{-- HANYA USER (BUKAN ADMIN) --}}
                    @if (Auth::user()->role === 'user')

                    <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="/profile">
                                👤 Profil
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('cart') ? 'active' : '' }}" href="/cart">
                                🛒 Keranjang
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('my-orders') ? 'active' : '' }}" href="/my-orders">
                                📦 Pesanan Saya
                            </a>
                        </li>

                    @endif
                @endauth

            </ul>

            <!-- KANAN (AUTH) -->
            <div class="d-flex align-items-center">

                @auth
                    <span class="text-white me-3 fw-bold">
                        {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger btn-sm">Logout</button>
                    </form>
                @else
                    <a class="btn btn-danger me-2" href="/login">Login</a>
                    <a class="btn btn-primary" href="/register">Register</a>
                @endauth

            </div>

        </div>
    </div>
</nav>