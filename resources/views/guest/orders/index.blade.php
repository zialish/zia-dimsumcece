@extends('layouts.guest.app')

@section('title', 'Riwayat Pesanan - Dimsum Cece')

@section('content')
    <div class="container py-5" style="min-height: 75vh;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="text-secondary">Beranda / Riwayat Pesanan</span>
                <h2 class="fw-bold mt-2 mb-1" style="color: #8B3E24;">Riwayat Pesanan Saya</h2>
                <p class="text-secondary mb-0">Pantau status dan rincian seluruh pesanan Dimsum Cece milikmu.</p>
            </div>
            <a href="{{ url('/#menu') }}" class="btn btn-warning rounded-pill px-4 fw-semibold text-white" style="background-color: #F5A623; border-color: #F5A623;">
                Pesan Dimsum Lagi
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="text-center p-5 rounded-4" style="background: #FFF8F1; border: 1px solid #f0e4dc;">
                <h5 class="fw-bold mb-2" style="color: #8B3E24;">Belum Ada Pesanan</h5>
                <p class="text-secondary mb-4">Kamu belum pernah melakukan pemesanan. Yuk pilih menu dimsum favoritmu!</p>
                <a href="{{ url('/#menu') }}" class="btn btn-warning rounded-pill px-4 fw-semibold text-white" style="background-color: #8B3E24; border-color: #8B3E24;">
                    Lihat Menu Dimsum
                </a>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="border: 1px solid #f0e4dc !important;">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead style="background: #FFF3E8; color: #713B26;">
                            <tr>
                                <th class="py-3 px-4">No. Pesanan</th>
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3">Produk</th>
                                <th class="py-3 px-3">Total Pembayaran</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="px-4 fw-bold" style="color: #713B26;">
                                        #{{ $order->order_id }}
                                    </td>
                                    <td class="px-3 text-secondary">
                                        {{ $order->created_at?->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-3">
                                        @foreach ($order->orderDetails->take(2) as $detail)
                                            <div class="small">
                                                {{ $detail->product->product_name ?? 'Produk tidak tersedia' }}
                                                <span class="text-secondary">x{{ $detail->quantity }}</span>
                                            </div>
                                        @endforeach
                                        @if ($order->orderDetails->count() > 2)
                                            <small class="text-secondary">+{{ $order->orderDetails->count() - 2 }} produk lainnya</small>
                                        @endif
                                    </td>
                                    <td class="px-3 fw-bold text-nowrap" style="color: #D96B27;">
                                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3">
                                        <span class="badge rounded-pill px-3 py-2 {{ $order->status_badge_class }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 text-end">
                                        <a href="{{ route('customer.orders.show', $order->order_id) }}"
                                           class="btn btn-sm rounded-pill px-3 text-white fw-semibold"
                                           style="background-color: #8B3E24;">
                                            Detail Pesanan
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
