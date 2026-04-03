<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <!-- css -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Bootstrap (optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="font-sans antialiased">

    @auth

        {{-- 👑 SUPER ADMIN --}}
        @if (Auth::user()->role === 'super_admin')

            <div class="d-flex flex-column min-vh-100">

                @include('layouts.NavSuperadmin')

                @include('layouts.footer')
            </div>


        {{-- 🛠️ ADMIN --}}
        @elseif (Auth::user()->role === 'admin')

            <div class="d-flex flex-column min-vh-100">

                <div class="d-flex flex-grow-1">

                    <!-- SIDEBAR -->
                    <div class="bg-dark text-white p-3" style="width: 250px;">
                        <h4 class="fw-bold text-center mb-4">⚡ ZallStore</h4>

                        <ul class="nav flex-column">

                            <li class="nav-item mb-2">
                                <a href="/admin/dashboard"
                                   class="nav-link text-white {{ request()->is('admin/dashboard') ? 'bg-warning text-dark' : '' }}">
                                   🏠 Dashboard
                                </a>
                            </li>

                            <li class="nav-item mb-2">
                                <a href="/product"
                                   class="nav-link text-white {{ request()->is('product*') ? 'bg-warning text-dark' : '' }}">
                                   📦 Product
                                </a>
                            </li>

                            <li class="nav-item mb-2">
                                <a href="/category"
                                   class="nav-link text-white {{ request()->is('category*') ? 'bg-warning text-dark' : '' }}">
                                   🗂️ Category
                                </a>
                            </li>

                            <li class="nav-item mb-2">
                                <a href="/orders"
                                   class="nav-link text-white {{ request()->is('orders*') ? 'bg-warning text-dark' : '' }}">
                                   🧾 Orders
                                </a>
                            </li>

                            <li class="nav-item mb-2">
                                <a href="/users"
                                   class="nav-link text-white {{ request()->is('users*') ? 'bg-warning text-dark' : '' }}">
                                   👤 Users
                                </a>
                            </li>

                            <li class="nav-item mb-2">
                                <a href="/carousel"
                                   class="nav-link text-white {{ request()->is('carousel*') ? 'bg-warning text-dark' : '' }}">
                                   🎞️ Carousel
                                </a>
                            </li>

                            <hr>

                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="btn btn-danger w-100">Logout</button>
                                </form>
                            </li>

                        </ul>
                    </div>

                    <!-- CONTENT -->
                    <div class="flex-grow-1 d-flex flex-column">

                        @isset($header)
                            <header class="bg-white shadow p-3">
                                {{ $header }}
                            </header>
                        @endisset

                        <main class="p-4 flex-grow-1">
                            @yield('content')
                        </main>

                    </div>

                </div>

                @include('layouts.footer')

            </div>


        {{-- 👤 USER --}}
        @elseif (Auth::user()->role === 'user')

            <div class="d-flex flex-column min-vh-100">

                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-grow-1">
                    @yield('content')
                </main>

                @include('layouts.footer')

            </div>

        @endif

    @endauth


    {{-- 👤 GUEST --}}
    @guest

        <div class="d-flex flex-column min-vh-100">

            @include('layouts.navigation')

            <main class="flex-grow-1">
                @yield('content')
            </main>

            @include('layouts.footer')

        </div>

    @endguest

</body>

</html>