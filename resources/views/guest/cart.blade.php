@extends('layouts.guest.app')

@section('title', 'Keranjang Belanja - Dimsum Cece')

@section('content')

    <style>
        .cart-page {
            padding-top: 55px;
            padding-bottom: 70px;
            min-height: 75vh;
        }

        .cart-title {
            color: #8B3E24;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .cart-subtitle {
            color: #777;
            font-size: 15px;
        }

        .cart-table-card,
        .summary-card {
            background: #fff;
            border: 1px solid #f0e4dc;
            border-radius: 16px;
            overflow: hidden;
        }

        .cart-table {
            margin-bottom: 0;
        }

        .cart-table thead th {
            background: #FFF3E8;
            color: #713B26;
            padding: 18px 14px;
            border-bottom: 1px solid #ead8ca;
            white-space: nowrap;
            font-weight: 700;
        }

        .cart-table tbody td {
            padding: 18px 14px;
            vertical-align: middle;
            color: #444;
        }

        .product-name {
            color: #713B26;
            font-weight: 700;
        }

        .product-price {
            white-space: nowrap;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quantity-input {
            width: 65px;
            height: 38px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-align: center;
            color: #333;
            background: #fff;
            padding: 5px;
        }

        .btn-update {
            background-color: #8B3E24 !important;
            color: #fff !important;
            border: 1px solid #8B3E24 !important;
            border-radius: 8px;
            padding: 9px 13px;
            font-weight: 600;
        }

        .btn-delete {
            background-color: #dc3545 !important;
            color: #fff !important;
            border: 1px solid #dc3545 !important;
            border-radius: 8px;
            padding: 9px 13px;
            font-weight: 600;
        }

        .btn-continue {
            display: inline-block;
            background-color: #8B3E24 !important;
            color: #fff !important;
            border: 1px solid #8B3E24 !important;
            border-radius: 30px;
            padding: 12px 24px;
            font-weight: 600;
            text-decoration: none;
        }

        .summary-card {
            padding: 26px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
        }

        .summary-title {
            color: #713B26;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .summary-label {
            color: #777;
        }

        .total-price {
            color: #D96B27;
            font-weight: 700;
        }

        .btn-checkout {
            display: block;
            width: 100%;
            background-color: #F5A623 !important;
            color: #fff !important;
            border: 1px solid #F5A623 !important;
            border-radius: 30px;
            padding: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: .2s;
        }

        .btn-update:hover,
        .btn-delete:hover,
        .btn-continue:hover,
        .btn-checkout:hover {
            filter: brightness(.92);
            color: #fff !important;
        }

        .empty-cart {
            background: #FFF8F1;
            border: 1px solid #f0e4dc;
            border-radius: 18px;
            padding: 55px 20px;
        }

        @media (max-width: 767px) {
            .cart-page {
                padding-top: 35px;
            }

            .summary-card {
                margin-top: 10px;
            }

            .cart-table thead th,
            .cart-table tbody td {
                padding: 13px 10px;
            }
        }
    </style>

    <div class="container cart-page">

        <div class="mb-4">
            <span class="text-secondary">Beranda / Keranjang</span>

            <h2 class="cart-title mt-2">
                Keranjang Belanja
            </h2>

            <p class="cart-subtitle">
                Periksa kembali pesanan dimsum favoritmu.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger rounded-3">
                {{ session('error') }}
            </div>
        @endif

        @if ($products->isEmpty())

            <div class="empty-cart text-center">
                <h5 class="fw-bold mb-2" style="color: #8B3E24;">
                    Keranjang Masih Kosong
                </h5>

                <p class="text-secondary mb-4">
                    Yuk, pilih dimsum favoritmu!
                </p>

                <a href="{{ url('/') }}" class="btn-continue">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="row g-4">

                <!-- Daftar Produk -->
                <div class="col-lg-8">

                    <div class="cart-table-card shadow-sm">
                        <div class="table-responsive">

                            <table class="table cart-table align-middle">

                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>
                                                <div class="product-name">
                                                    {{ $product->product_name }}
                                                </div>
                                            </td>

                                            <td class="product-price">
                                                Rp{{ number_format($product->price, 0, ',', '.') }}
                                            </td>

                                            <td>
                                                <form action="{{ route('cart.update', $product->product_id) }}"
                                                    method="POST" class="quantity-form">

                                                    @csrf
                                                    @method('PUT')

                                                    <input type="number" name="quantity"
                                                        value="{{ $cart[$product->product_id] }}" min="1"
                                                        max="{{ $product->stock }}" class="quantity-input" required>

                                                    <button type="submit" class="btn btn-sm btn-update">
                                                        Update
                                                    </button>

                                                </form>
                                            </td>

                                            <td class="product-price">
                                                <span class="total-price">
                                                    Rp{{ number_format($product->price * $cart[$product->product_id], 0, ',', '.') }}
                                                </span>
                                            </td>

                                            <td>
                                                <form action="{{ route('cart.destroy', $product->product_id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-delete">
                                                        Hapus
                                                    </button>

                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    </div>

                    <a href="{{ url('/') }}" class="btn-continue mt-3">
                        ← Lanjut Belanja
                    </a>

                </div>

                <!-- Ringkasan Pesanan -->
                <div class="col-lg-4">

                    <div class="summary-card">

                        <h5 class="summary-title">
                            Ringkasan Pesanan
                        </h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="summary-label">
                                Jumlah jenis produk
                            </span>

                            <span class="fw-semibold">
                                {{ $products->count() }} produk
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="summary-label">
                                Total belanja
                            </span>

                            <span class="fw-semibold">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">
                                Total Pembayaran
                            </span>

                            <span class="total-price fs-5">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn-checkout">
                            Checkout
                        </a>

                        <small class="text-secondary d-block text-center mt-3">
                            Pastikan pesananmu sudah sesuai sebelum checkout.
                        </small>

                    </div>

                </div>

            </div>

        @endif

    </div>

@endsection
