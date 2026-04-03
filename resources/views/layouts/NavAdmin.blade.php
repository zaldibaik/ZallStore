<link rel="stylesheet" href="{{ asset('css/app.css') }}">

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">

        <h4 class="fw-bold text-center mb-4">⚡ ZallStore</h4>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a href="/admin/dashboard" class="nav-link text-white">
                    🏠 Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/product" class="nav-link text-white">
                    📦 Product
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/category" class="nav-link text-white">
                    🗂️ Category
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/orders" class="nav-link text-white">
                    🧾 Orders
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/users" class="nav-link text-white">
                    👤 Users
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/carousel" class="nav-link text-white">
                    🎞️ Carousel
                </a>
            </li>

            <hr class="bg-light">

            <li class="nav-item mb-2">
                <a href="/" class="nav-link text-warning fw-bold">
                    ⬅️ Kembali ke Website
                </a>
            </li>

        </ul>

    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1 p-4">
        @yield('content')
    </div>

</div>