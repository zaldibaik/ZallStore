<div class="d-flex">

    <!-- SIDEBAR SUPER ADMIN -->
    <div class="bg-black text-white p-3" style="width: 260px;">

        <!-- BRAND -->
        <h4 class="fw-bold text-warning text-center mb-4">
            👑 Super Admin
        </h4>

        <ul class="nav flex-column">

            <!-- DASHBOARD -->
            <li class="nav-item mb-2">
                <a href="/admin/dashboard"
                   class="nav-link text-white {{ request()->is('admin/dashboard') ? 'bg-warning text-dark' : '' }}">
                   📊 Dashboard
                </a>
            </li>

            <!-- MANAGEMENT -->
            <li class="nav-item mb-2">
                <span class="text-warning fw-bold">⚙️ Management</span>
            </li>

            <li class="nav-item mb-2">
                <a href="/product"
                   class="nav-link text-white {{ request()->is('product*') ? 'bg-warning text-dark' : '' }}">
                   📦 Product
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/orders"
                   class="nav-link text-white {{ request()->is('orders*') ? 'bg-warning text-dark' : '' }}">
                   🧾 Orders
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/carousel"
                   class="nav-link text-white {{ request()->is('carousel*') ? 'bg-warning text-dark' : '' }}">
                   🎞️ Carousel
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="/category"
                   class="nav-link text-white {{ request()->is('category*') ? 'bg-warning text-dark' : '' }}">
                   🗂️ Category
                </a>
            </li>

            <!-- USER MANAGEMENT -->
            <li class="nav-item mb-2">
                <span class="text-warning fw-bold">👤 Users</span>
            </li>

            <li class="nav-item mb-2">
                <a href="/users"
                   class="nav-link text-white {{ request()->is('users') ? 'bg-warning text-dark' : '' }}">
                   All Users
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="/users/create"
                   class="nav-link text-white {{ request()->is('users/create') ? 'bg-warning text-dark' : '' }}">
                   Tambah User
                </a>
            </li>

            <!-- SUPER CONTROL -->
            <li class="nav-item mb-2">
                <span class="text-danger fw-bold">🔥 Super Control</span>
            </li>

            <li class="nav-item mb-2">
                <a href="/users"
                   class="nav-link text-danger {{ request()->is('users') ? 'bg-danger text-white' : '' }}">
                   🚨 Manage Admin
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="/settings"
                   class="nav-link text-danger {{ request()->is('settings') ? 'bg-danger text-white' : '' }}">
                   ⚙️ Website Settings
                </a>
            </li>

            <!-- 🔥 TAMBAHAN FITUR SUPER ADMIN -->
            <li class="nav-item mb-2">
                <span class="text-warning fw-bold">🚀 Advanced</span>
            </li>

            <li class="nav-item mb-2">
                <a href="/discount"
                   class="nav-link text-white {{ request()->is('discount') ? 'bg-warning text-dark' : '' }}">
                   🎟️ Discount
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/voucher"
                   class="nav-link text-white {{ request()->is('voucher*') ? 'bg-warning text-dark' : '' }}">
                   🎫 Voucher
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/reports"
                   class="nav-link text-white {{ request()->is('reports*') ? 'bg-warning text-dark' : '' }}">
                   📊 Reports
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="/analytics"
                   class="nav-link text-white {{ request()->is('analytics*') ? 'bg-warning text-dark' : '' }}">
                   📈 Analytics
                </a>
            </li>

            <li class="nav-item mb-2">
                <span class="text-danger fw-bold">⚙️ System</span>
            </li>

            <li class="nav-item mb-2">
                <a href="/logs"
                   class="nav-link text-danger {{ request()->is('logs*') ? 'bg-danger text-white' : '' }}">
                   📜 Logs
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/backup"
                   class="nav-link text-danger {{ request()->is('backup*') ? 'bg-danger text-white' : '' }}">
                   💾 Backup
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="/maintenance"
                   class="nav-link text-danger {{ request()->is('maintenance*') ? 'bg-danger text-white' : '' }}">
                   🚧 Maintenance
                </a>
            </li>

            <hr class="bg-light">

            <!-- USER INFO -->
            <li class="nav-item mb-2 text-center">
                <span class="text-warning fw-bold">
                    👑 {{ Auth::user()->name }}
                </span>
            </li>

            <!-- LOGOUT -->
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