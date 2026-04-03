<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row">

            <!-- BRAND -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Zaldi Store</h5>
                <p class="text-muted">
                    Toko online terpercaya dengan produk berkualitas dan harga terbaik.
                </p>
            </div>

            <!-- MENU -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Menu</h5>

                <ul class="list-unstyled">

                    <li>
                        <a class="text-white text-decoration-none" href="/">Home</a>
                    </li>

                    @auth

                        {{-- 👑 SUPER ADMIN --}}
                        @if (Auth::user()->role === 'super_admin')

                            <li><a class="text-warning text-decoration-none" href="/admin/dashboard">Dashboard</a></li>
                            <li><a class="text-warning text-decoration-none" href="/users">Manage Users</a></li>
                            <li><a class="text-warning text-decoration-none" href="/settings">Settings</a></li>
                            <li class="mt-2 text-warning fw-bold">
                                👑 Super Admin: {{ Auth::user()->name }}
                            </li>

                        {{-- 🛠️ ADMIN --}}
                        @elseif (Auth::user()->role === 'admin')

                            <li><a class="text-white text-decoration-none" href="/product">Management Product</a></li>
                            <li><a class="text-white text-decoration-none" href="/orders">Orders</a></li>
                            <li><a class="text-white text-decoration-none" href="/users">Users</a></li>
                            <li class="mt-2 text-info fw-bold">
                                🛠️ Admin: {{ Auth::user()->name }}
                            </li>

                        {{-- 👤 USER --}}
                        @elseif (Auth::user()->role === 'user')

                            <li><a class="text-white text-decoration-none" href="/profile">Profil</a></li>
                            <li><a class="text-white text-decoration-none" href="/cart">Keranjang</a></li>
                            <li><a class="text-white text-decoration-none" href="/my-orders">Pesanan</a></li>
                            <li class="mt-2 text-success fw-bold">
                                👤 User: {{ Auth::user()->name }}
                            </li>

                        @endif

                    @endauth

                    {{-- 🚫 GUEST --}}
                    @guest
                        <li><a class="text-white text-decoration-none" href="/login">Login</a></li>
                        <li><a class="text-white text-decoration-none" href="/register">Register</a></li>
                    @endguest

                </ul>
            </div>

            <!-- KONTAK -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Kontak</h5>
                <p class="mb-1">📧 email@email.com</p>
                <p class="mb-1">📱 08xxxxxxxxxx</p>
                <p>📍 Indonesia</p>
            </div>

        </div>

        <hr class="bg-light">

        <!-- COPYRIGHT -->
        <div class="text-center">
            <p class="mb-0">
                © 2026 <span class="fw-bold">Zaldi Store</span> | All Rights Reserved
            </p>
        </div>
    </div>
</footer>