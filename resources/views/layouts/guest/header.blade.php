@php
    $cartCount = array_sum(session('cart', []));
@endphp

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-inline-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Dimsum Cece" style="height: 56px; width: auto;">
            <span class="fs-3 fw-bold ms-2" style="color: #8B3E24;">
                Dimsum Cece
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDimsum"
            aria-controls="navbarDimsum" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarDimsum">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#menu') }}">Menu Dimsum</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#tentang') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#ulasan-pelanggan') }}">Ulasan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#kontak') }}">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cart.*') ? 'active fw-bold' : '' }} d-inline-flex align-items-center gap-1"
                       href="{{ route('cart.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Keranjang</span>
                        @if ($cartCount > 0)
                            <span class="badge rounded-pill bg-danger text-white ms-1">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>

                @auth
                    <li class="nav-item dropdown">
                        <a class="btn btn-warning px-3 dropdown-toggle d-inline-flex align-items-center gap-2 text-white fw-semibold"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (Auth::user()->profile_photo_url)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="nav-avatar">
                            @else
                                <i class="fas fa-user-circle"></i>
                            @endif
                            <span>{{ Auth::user()->name }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                                <span class="dropdown-item-text small text-secondary">
                                    Role: <strong>{{ Auth::user()->role }}</strong>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>

                            @if (Auth::user()->isAdmin())
                                <li>
                                    <a class="dropdown-item fw-semibold" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2 text-warning"></i> Dashboard Admin
                                    </a>
                                </li>
                            @endif

                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user me-2 text-secondary"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('customer.orders.index') }}">
                                    <i class="fas fa-receipt me-2 text-secondary"></i> Riwayat Pesanan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger fw-semibold">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-warning px-4 text-white fw-semibold" href="{{ route('login') }}">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
