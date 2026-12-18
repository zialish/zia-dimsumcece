@extends('layouts.guest.app')

@section('title', 'Dimsum Cece - Aneka Dimsum Lezat & Hangat')

@section('content')

    @if (session('success') || session('error'))
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-0" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mt-2 mb-0" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        </div>
    @endif

    <style>
        .hero-dimsum-frame {
            display: inline-block;
            width: clamp(240px, 72vw, 390px);
            max-width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 50%;
            padding: 8px;
            background: rgba(255, 255, 255, 0.35);
            border: 4px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 18px 40px rgba(113, 59, 38, 0.24);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .hero-dimsum-frame:hover {
            transform: translateY(-6px) scale(1.015);
            box-shadow: 0 24px 48px rgba(113, 59, 38, 0.30);
        }

        .hero-dimsum-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            object-position: center 42%;
            display: block;
        }
    </style>

    <!-- Hero Section -->
    <section class="py-5 overflow-hidden bg-primary" id="home">
        <div class="container">
            <div class="row flex-center">
                <div class="col-md-5 col-lg-6 order-0 order-md-1 mt-4 mt-md-0 text-center">
                    <a class="hero-dimsum-frame" href="#menu">
                        <img class="hero-dimsum-img" src="{{ asset('images/hero-dimsum.jpg') }}" alt="Aneka Dimsum Kukus Dimsum Cece" />
                    </a>
                </div>
                <div class="col-md-7 col-lg-6 py-6 text-md-start text-center">
                    <h1 class="display-1 fs-md-5 fs-lg-6 fs-xl-7 text-light fw-bold">
                        Lapar? Yuk Pesan Dimsum Cece!
                    </h1>
                    <p class="text-800 mb-4 fs-2">
                        Dimsum rumahan hangat, lembut, dan penuh isian pilihan.<br class="d-none d-xxl-block" />
                        Cari menu favoritmu dan pesan langsung dari rumah.
                    </p>
                    <div class="card w-xxl-75 border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <form action="{{ url('/#menu') }}" method="GET" class="row gx-2 gy-2 align-items-center">
                                @if ($selectedCategory)
                                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                                @endif
                                <div class="col">
                                    <div class="input-group-icon">
                                        <i class="fas fa-search text-danger input-box-icon"></i>
                                        <label class="visually-hidden" for="heroSearch">Cari Dimsum</label>
                                        <input class="form-control input-box form-foodwagon-control"
                                               id="heroSearch" name="search" type="text"
                                               value="{{ $search }}"
                                               placeholder="Cari menu dimsum favoritmu..." />
                                    </div>
                                </div>
                                <div class="d-grid gap-3 col-sm-auto">
                                    <button class="btn btn-danger px-4" type="submit">Cari Menu</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Pemesanan / Tentang Kami -->
    <section class="py-5 bg-primary-gradient" id="tentang">
        <div class="container">
            <div class="row justify-content-center g-0">
                <div class="col-xl-10">
                    <div class="col-lg-8 text-center mx-auto mb-5">
                        <h2 class="fw-bold text-danger fs-3 fs-lg-5 lh-sm mb-2">Cara Mudah Pesan di Dimsum Cece</h2>
                        <p class="text-secondary mb-0">
                            Setiap porsi dimsum disiapkan segar dengan bahan berkualitas dan higienis.
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-3 mb-4 mb-md-0">
                            <div class="text-center px-2">
                                <img class="shadow-icon" src="{{ asset('assets/img/gallery/order.png') }}" height="96" alt="Pilih Menu" />
                                <h5 class="mt-4 fw-bold" style="color: #713B26;">1. Pilih Menu</h5>
                                <p class="text-secondary mb-0">Jelajahi varian dimsum favorit dan tambahkan ke keranjang.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3 mb-4 mb-md-0">
                            <div class="text-center px-2">
                                <img class="shadow-icon" src="{{ asset('assets/img/gallery/location.png') }}" height="96" alt="Isi Alamat" />
                                <h5 class="mt-4 fw-bold" style="color: #713B26;">2. Lengkapi Alamat</h5>
                                <p class="text-secondary mb-0">Masukkan nomor HP aktif dan alamat pengiriman saat checkout.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3 mb-4 mb-md-0">
                            <div class="text-center px-2">
                                <img class="shadow-icon" src="{{ asset('assets/img/gallery/pay.png') }}" height="96" alt="Konfirmasi" />
                                <h5 class="mt-4 fw-bold" style="color: #713B26;">3. Pesanan Diproses</h5>
                                <p class="text-secondary mb-0">Email konfirmasi dikirim otomatis dan admin segera menyiapkan pesanan.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center px-2">
                                <img class="shadow-icon" src="{{ asset('assets/img/gallery/meals.png') }}" height="96" alt="Nikmati Dimsum" />
                                <h5 class="mt-4 fw-bold" style="color: #713B26;">4. Nikmati Hangat</h5>
                                <p class="text-secondary mb-0">Pesanan diantar ke alamatmu dan siap dinikmati bersama keluarga.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Menu Dimsum -->
    <section class="py-5 overflow-hidden" id="menu">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-4">
                    <h2 class="fw-bold fs-3 fs-lg-5 lh-sm" style="color: #8B3E24;">Menu Dimsum Kami</h2>
                    <p class="text-secondary">Pilih dimsum favoritmu, lihat galeri foto, dan cek ketersediaan stok.</p>
                </div>
            </div>

            <!-- Filter Kategori & Pencarian -->
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4" style="background: #FFF8F1; border: 1px solid #f0e4dc !important;">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ url('/' . ($search !== '' ? '?search=' . urlencode($search) : '') . '#menu') }}"
                               class="btn btn-sm rounded-pill px-3 {{ empty($selectedCategory) ? 'btn-warning text-white fw-semibold' : 'btn-outline-secondary bg-white' }}">
                                Semua Kategori
                            </a>
                            @foreach ($categories as $category)
                                <a href="{{ url('/?' . http_build_query(array_filter(['category' => $category->category_id, 'search' => $search])) . '#menu') }}"
                                   class="btn btn-sm rounded-pill px-3 {{ (string) $selectedCategory === (string) $category->category_id ? 'btn-warning text-white fw-semibold' : 'btn-outline-secondary bg-white' }}">
                                    {{ $category->category_name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <form action="{{ url('/#menu') }}" method="GET" class="d-flex gap-2">
                            @if ($selectedCategory)
                                <input type="hidden" name="category" value="{{ $selectedCategory }}">
                            @endif
                            <input type="text" name="search" class="form-control rounded-pill"
                                   value="{{ $search }}" placeholder="Cari nama atau deskripsi dimsum...">
                            <button type="submit" class="btn btn-cece rounded-pill px-3 text-nowrap">
                                <i class="fas fa-search"></i>
                            </button>
                            @if ($search !== '' || ! empty($selectedCategory))
                                <a href="{{ url('/#menu') }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <!-- Grid Produk -->
            <div class="row g-4">
                @forelse ($products as $product)
                    @include('guest.partials.product-card', ['product' => $product])
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="p-5 rounded-4" style="background: #FFF8F1; border: 1px solid #f0e4dc;">
                            <h5 class="fw-bold mb-2" style="color: #8B3E24;">Menu Tidak Ditemukan</h5>
                            <p class="text-secondary mb-3">
                                @if ($search !== '' || ! empty($selectedCategory))
                                    Tidak ada produk yang cocok dengan pencarian atau filter kategori saat ini.
                                @else
                                    Belum ada produk yang tersedia saat ini.
                                @endif
                            </p>
                            @if ($search !== '' || ! empty($selectedCategory))
                                <a href="{{ url('/#menu') }}" class="btn btn-warning rounded-pill px-4 text-white fw-semibold">
                                    Tampilkan Semua Menu
                                </a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Ulasan Pelanggan -->
    @include('guest.partials.review-list', ['reviews' => $reviews])

    <!-- CTA Banner -->
    <section class="py-5" style="background: linear-gradient(135deg, #8B3E24 0%, #D96B27 100%);">
        <div class="container text-center text-white py-3">
            <h2 class="fw-bold mb-3 text-white">Siap Menikmati Dimsum Hangat Hari Ini?</h2>
            <p class="mb-4 opacity-75">Pesan sekarang melalui keranjang belanja dan pantau status pesananmu kapan saja.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('cart.index') }}" class="btn btn-warning btn-lg rounded-pill px-4 text-white fw-bold">
                    <i class="fas fa-shopping-cart me-2"></i> Lihat Keranjang
                </a>
                @auth
                    <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-bold">
                        Riwayat Pesanan
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-bold">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </section>

@endsection
