@extends('layouts.admin.app')

@section('title', 'Detail Pesanan #' . $order->order_id . ' | Dimsum Cece')

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="fs-3 mb-1">Detail Pesanan #{{ $order->order_id }}</h1>
                <p class="text-secondary mb-0">
                    Tanggal pesanan: {{ $order->created_at?->format('d M Y, H:i') }}
                </p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                ← Kembali ke Daftar Pesanan
            </a>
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

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Item Produk Pesanan</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga Satuan</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderDetails as $detail)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $detail->product->product_name ?? 'Produk dihapus' }}</div>
                                            @if ($detail->product)
                                                <small class="text-secondary">Stok saat ini: {{ $detail->product->stock }}</small>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $detail->quantity }}</td>
                                        <td class="text-end text-nowrap fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total Pembayaran</th>
                                    <th class="text-end fs-5 text-danger">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Pelanggan &amp; Pengiriman</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-secondary d-block">Nama Pelanggan</small>
                            <strong>{{ $order->user->name ?? 'Pelanggan' }}</strong>
                        </div>
                        <div class="mb-3">
                            <small class="text-secondary d-block">Email</small>
                            <span>{{ $order->user->email ?? '-' }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-secondary d-block">Nomor HP</small>
                            <span>{{ $order->phone }}</span>
                        </div>
                        <div class="mb-0">
                            <small class="text-secondary d-block">Alamat Pengiriman</small>
                            <span>{{ $order->delivery_address }}</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Perbarui Status Pesanan</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-secondary d-block mb-1">Status Saat Ini</small>
                            <span class="badge fs-6 {{ $order->status_badge_class }}">{{ $order->status }}</span>
                        </div>

                        <form action="{{ route('admin.orders.update-status', $order->order_id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="status" class="form-label">Ubah Status</label>
                                <select name="status" id="status" class="form-select"
                                    {{ $order->status === \App\Models\Order::STATUS_CANCELLED ? 'disabled' : '' }} required>
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @if ($order->status !== \App\Models\Order::STATUS_CANCELLED)
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check-circle me-1"></i> Simpan Status
                                </button>
                                <small class="text-secondary d-block mt-2">
                                    Catatan: Membatalkan pesanan akan mengembalikan stok produk secara otomatis.
                                </small>
                            @else
                                <small class="text-danger d-block">
                                    Pesanan berstatus Dibatalkan tidak dapat diubah lagi.
                                </small>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
