@extends('layouts.admin.app')

@section('title', 'Dashboard Admin | Dimsum Cece')

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="fs-3 fw-bold mb-1" style="color: #713d32;">Dashboard Admin</h1>
                <p class="text-secondary mb-0">Ringkasan operasional dan data penjualan Dimsum Cece.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-warning btn-sm text-white">
                    <i class="bi bi-bag-check me-1"></i> Kelola Pesanan
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Ringkasan Kartu Utama -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-secondary small fw-semibold">Total Produk</div>
                                <div class="fs-2 fw-bold mt-1">{{ $totalProducts }}</div>
                                <small class="text-success">{{ $availableProducts }} produk tersedia</small>
                            </div>
                            <span class="badge text-bg-primary p-3 rounded-3">
                                <i class="bi bi-box-seam fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-secondary small fw-semibold">Total Kategori</div>
                                <div class="fs-2 fw-bold mt-1">{{ $totalCategories }}</div>
                                <small class="text-secondary">{{ $activeCategories }} kategori aktif</small>
                            </div>
                            <span class="badge text-bg-info p-3 rounded-3">
                                <i class="bi bi-tags fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-secondary small fw-semibold">Pelanggan</div>
                                <div class="fs-2 fw-bold mt-1">{{ $totalCustomerUsers }}</div>
                                <small class="text-secondary">{{ $totalCustomersData }} data kontak pelanggan</small>
                            </div>
                            <span class="badge text-bg-warning text-white p-3 rounded-3">
                                <i class="bi bi-people fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-secondary small fw-semibold">Total Pesanan</div>
                                <div class="fs-2 fw-bold mt-1">{{ $totalOrders }}</div>
                                <small class="text-warning fw-semibold">{{ $pendingOrders }} menunggu diproses</small>
                            </div>
                            <span class="badge text-bg-success p-3 rounded-3">
                                <i class="bi bi-receipt fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendapatan & Statistik Pesanan -->
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0 fw-semibold">Grafik Pesanan &amp; Pendapatan (7 Hari Terakhir)</h3>
                        <span class="badge text-bg-light">Data Database Real-time</span>
                    </div>
                    <div class="card-body">
                        <canvas id="ordersChart" height="115"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h3 class="card-title mb-0 fw-semibold">Ringkasan Pendapatan &amp; Status</h3>
                    </div>
                    <div class="card-body">
                        <div class="p-3 rounded-3 mb-3" style="background-color: #FFF3E8;">
                            <div class="small text-secondary">Total Pendapatan (Non-Batal)</div>
                            <div class="fs-4 fw-bold" style="color: #D96B27;">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </div>
                            <small class="text-secondary">
                                Pendapatan Selesai: Rp {{ number_format($completedRevenue, 0, ',', '.') }}
                            </small>
                        </div>

                        <h6 class="fw-semibold text-secondary mb-2">Statistik Status Pesanan</h6>
                        <ul class="list-group list-group-flush">
                            @foreach ($orderStatusStats as $statusName => $count)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>{{ $statusName }}</span>
                                    <span class="badge rounded-pill text-bg-secondary">{{ $count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Pesanan Terbaru, Stok Menipis, & Ulasan Terbaru -->
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0 fw-semibold">Pesanan Terbaru</h3>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Semua Pesanan</a>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No.</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr>
                                        <td class="ps-3 fw-semibold">#{{ $order->order_id }}</td>
                                        <td>
                                            <div>{{ $order->user->name ?? 'Pelanggan' }}</div>
                                            <small class="text-secondary">{{ $order->created_at?->format('d/m/Y H:i') }}</small>
                                        </td>
                                        <td class="text-nowrap">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge {{ $order->status_badge_class }}">{{ $order->status }}</span>
                                        </td>
                                        <td class="pe-3 text-end">
                                            <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn btn-sm btn-outline-secondary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">Belum ada pesanan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0 fw-semibold">Stok Menipis (≤ 5)</h3>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">Kelola Produk</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse ($lowStockProducts as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold">{{ $item->product_name }}</div>
                                        <small class="text-secondary">{{ $item->category->category_name ?? 'Tanpa Kategori' }}</small>
                                    </div>
                                    <span class="badge {{ $item->stock === 0 ? 'text-bg-danger' : 'text-bg-warning' }}">
                                        Stok: {{ $item->stock }}
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-secondary py-3">Semua stok produk aman.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0 fw-semibold">Ulasan Terbaru</h3>
                        <a href="{{ route('review-replies.index') }}" class="btn btn-sm btn-outline-secondary">Balas Ulasan</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse ($recentReviews as $review)
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <strong>{{ $review->customer_name }}</strong>
                                        <span class="text-warning">{{ $review->rating }}/5 ★</span>
                                    </div>
                                    <small class="text-secondary d-block">{{ $review->product->product_name ?? '-' }}</small>
                                    <div class="small mt-1">{{ \Illuminate\Support\Str::limit($review->comment, 70) }}</div>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-secondary py-3">Belum ada ulasan.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('ordersChart');
            if (!canvas || typeof Chart === 'undefined') return;

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Pendapatan (Rp)',
                            data: @json($chartRevenues),
                            backgroundColor: 'rgba(245, 166, 35, 0.75)',
                            borderColor: '#D96B27',
                            borderWidth: 1,
                            yAxisID: 'y',
                        },
                        {
                            label: 'Jumlah Pesanan',
                            data: @json($chartOrders),
                            type: 'line',
                            borderColor: '#8B3E24',
                            backgroundColor: '#8B3E24',
                            tension: 0.3,
                            yAxisID: 'y1',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        y: {
                            type: 'linear',
                            position: 'left',
                            beginAtZero: true,
                            title: { display: true, text: 'Pendapatan (Rp)' }
                        },
                        y1: {
                            type: 'linear',
                            position: 'right',
                            beginAtZero: true,
                            grid: { drawOnChartArea: false },
                            ticks: { stepSize: 1 },
                            title: { display: true, text: 'Pesanan' }
                        }
                    }
                }
            });
        });
    </script>
@endpush
