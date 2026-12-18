{{-- Start sidebar --}}
<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link text-decoration-none"
            style="height: 70px; padding: 5px 12px; display: flex; align-items: center; justify-content: flex-start;">

            <img src="{{ asset('images/logo.png') }}" alt="Logo Dimsum Cece"
                style="width: 56px; height: 56px; object-fit: contain; margin: 0 6px 0 0; padding: 0; flex-shrink: 0;">

            <span
                style="color: #c2c7d0; font-size: 20px; font-weight: 500; margin: 0; padding: 0; line-height: 1; white-space: nowrap;">
                Dimsum Cece
            </span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Navigasi Admin">
            <ul class="nav sidebar-menu flex-column" role="menu">

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}"
                        class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bag-check"></i>
                        <p>Pesanan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('products.index') }}"
                        class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Produk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('categories.index') }}"
                        class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('customers.index') }}"
                        class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-person-vcard"></i>
                        <p>Pelanggan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Pengguna (User)</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('reviews.index') }}"
                        class="nav-link {{ request()->routeIs('reviews.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-star"></i>
                        <p>Ulasan Produk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('review-replies.index') }}"
                        class="nav-link {{ request()->routeIs('review-replies.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-chat-dots"></i>
                        <p>Balasan Ulasan</p>
                    </a>
                </li>

                <li class="nav-header mt-2">AKUN</li>

                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">
                        <i class="nav-icon bi bi-shop"></i>
                        <p>Halaman Toko</p>
                    </a>
                </li>

                <li class="nav-item px-3 py-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>
{{-- End sidebar --}}
