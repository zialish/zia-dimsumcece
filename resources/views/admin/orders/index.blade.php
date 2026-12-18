@extends('layouts.admin.app')

@section('title', 'Manajemen Pesanan | Dimsum Cece')

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="fs-3 mb-1">Manajemen Pesanan</h1>
                <p class="text-secondary mb-0">Kelola seluruh pesanan pelanggan Dimsum Cece.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter & Pencarian -->
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control"
                               value="{{ $search }}" placeholder="Cari no. pesanan, nama pelanggan, atau no. HP...">
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        @if ($search !== '' || ! empty($status))
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Pesanan</h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Nomor HP</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="fw-bold">#{{ $order->order_id }}</td>
                                <td class="text-nowrap">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $order->user->name ?? 'Pelanggan' }}</div>
                                    <small class="text-secondary">{{ $order->user->email ?? '-' }}</small>
                                </td>
                                <td>{{ $order->phone }}</td>
                                <td>{{ $order->orderDetails->sum('quantity') }} pcs</td>
                                <td class="text-nowrap fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $order->status_badge_class }}">{{ $order->status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->order_id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">
                                    Belum ada pesanan yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($orders->hasPages())
                <div class="card-footer">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
