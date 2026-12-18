@extends('layouts.guest.app')

@section('title', 'Detail Pesanan #' . $order->order_id . ' - Dimsum Cece')

@section('content')
    <div class="container py-5" style="min-height: 75vh;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="text-secondary">Beranda / Riwayat Pesanan / #{{ $order->order_id }}</span>
                <h2 class="fw-bold mt-2 mb-1" style="color: #8B3E24;">Pesanan #{{ $order->order_id }}</h2>
                <p class="text-secondary mb-0">
                    Dipesan pada {{ $order->created_at?->format('d M Y, H:i') }}
                </p>
            </div>
            <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                ← Kembali ke Riwayat
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="border: 1px solid #f0e4dc !important;">
                    <div class="card-header py-3 px-4" style="background: #FFF3E8; border-bottom: 1px solid #ead8ca;">
                        <h5 class="fw-bold mb-0" style="color: #713B26;">Detail Produk Pesanan</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3">Produk</th>
                                    <th class="px-3 py-3">Harga Satuan</th>
                                    <th class="px-3 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderDetails as $detail)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                @if ($detail->product && $detail->product->primary_image_path)
                                                    <img src="{{ asset('storage/' . $detail->product->primary_image_path) }}"
                                                         alt="{{ $detail->product->product_name }}"
                                                         style="width: 56px; height: 56px; object-fit: cover; border-radius: 10px;">
                                                @endif
                                                <div>
                                                    <div class="fw-bold" style="color: #713B26;">
                                                        {{ $detail->product->product_name ?? 'Produk tidak tersedia' }}
                                                    </div>
                                                    @if ($detail->product && $order->status === \App\Models\Order::STATUS_COMPLETED)
                                                        <a href="{{ route('reviews.create', ['product_id' => $detail->product_id]) }}"
                                                           class="small text-decoration-none" style="color: #D96B27;">
                                                            Beri Ulasan Produk →
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 text-nowrap">
                                            Rp{{ number_format($detail->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-3 py-3 text-center">
                                            {{ $detail->quantity }}
                                        </td>
                                        <td class="px-4 py-3 text-end fw-semibold text-nowrap" style="color: #D96B27;">
                                            Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background: #FFF8F1;">
                                    <td colspan="3" class="px-4 py-3 text-end fw-bold">Total Pembayaran</td>
                                    <td class="px-4 py-3 text-end fw-bold fs-5" style="color: #D96B27;">
                                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4" style="border: 1px solid #f0e4dc !important;">
                    <h5 class="fw-bold mb-3" style="color: #713B26;">Informasi Pesanan</h5>

                    <div class="mb-3">
                        <small class="text-secondary d-block">Status Pesanan</small>
                        <span class="badge rounded-pill px-3 py-2 mt-1 {{ $order->status_badge_class }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <small class="text-secondary d-block">Nama Penerima</small>
                        <span class="fw-semibold">{{ $order->user->name ?? Auth::user()->name }}</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-secondary d-block">Nomor HP</small>
                        <span class="fw-semibold">{{ $order->phone }}</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-secondary d-block">Alamat Pengiriman</small>
                        <span class="fw-semibold">{{ $order->delivery_address }}</span>
                    </div>

                    <hr>

                    <a href="{{ route('reviews.create') }}" class="btn btn-warning w-100 rounded-pill fw-semibold text-white" style="background-color: #F5A623; border-color: #F5A623;">
                        Tulis Ulasan Produk
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
