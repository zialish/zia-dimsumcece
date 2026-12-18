@extends('layouts.guest.app')

@section('title', 'Checkout - Dimsum Cece')

@section('content')

    <style>
        .checkout-page {
            padding-top: 55px;
            padding-bottom: 70px;
            min-height: 75vh;
        }

        .checkout-title {
            color: #8B3E24;
            font-weight: 700;
        }

        .checkout-card {
            background: #fff;
            border: 1px solid #f0e4dc;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .04);
        }

        .checkout-card h5 {
            color: #713B26;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .checkout-card .form-label {
            font-weight: 600;
            color: #555;
        }

        .checkout-card .form-control {
            border-radius: 9px;
            padding: 12px;
        }

        .checkout-card .form-control:focus {
            border-color: #D96B27;
            box-shadow: 0 0 0 .2rem rgba(217, 107, 39, .12);
        }

        .checkout-submit {
            background: #F5A623 !important;
            color: #fff !important;
            border: 1px solid #F5A623 !important;
            border-radius: 30px;
            padding: 13px;
            font-weight: 700;
            width: 100%;
        }

        .checkout-back {
            display: inline-block;
            color: #8B3E24;
            text-decoration: none;
            font-weight: 600;
        }

        .checkout-total {
            color: #D96B27;
            font-size: 21px;
            font-weight: 700;
        }
    </style>

    <div class="container checkout-page">

        <div class="mb-4">
            <span class="text-secondary">Beranda / Keranjang / Checkout</span>

            <h2 class="checkout-title mt-2">
                Checkout Pesanan
            </h2>

            <p class="text-secondary">
                Lengkapi informasi pengiriman pesananmu.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">

            <!-- Form Pengiriman -->
            <div class="col-lg-7">
                <div class="checkout-card">

                    <h5>Informasi Pengiriman</h5>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="phone" class="form-control" placeholder="Masukkan nomor HP"
                                value="{{ old('phone', Auth::user()->phone) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="delivery_address" class="form-control" rows="4" placeholder="Masukkan alamat lengkap pengiriman"
                                required>{{ old('delivery_address', Auth::user()->address) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 rounded-pill">
                            Buat Pesanan
                        </button>

                        <small class="text-secondary d-block text-center mt-3">
                            Pastikan informasi pengiriman sudah benar.
                        </small>

                    </form>

                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="col-lg-5">
                <div class="checkout-card">

                    <h5>Ringkasan Pesanan</h5>

                    @foreach ($products as $product)
                        <div class="d-flex justify-content-between gap-3 mb-3">
                            <div>
                                <div class="fw-bold">
                                    {{ $product->product_name }}
                                </div>

                                <small class="text-secondary">
                                    {{ $cart[$product->product_id] }} x
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </small>
                            </div>

                            <div class="fw-semibold text-nowrap">
                                Rp{{ number_format($product->price * $cart[$product->product_id], 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Pembayaran</span>

                        <span class="checkout-total">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <a href="{{ route('cart.index') }}" class="checkout-back mt-4">
                        ← Kembali ke Keranjang
                    </a>

                </div>
            </div>

        </div>
    </div>

@endsection
