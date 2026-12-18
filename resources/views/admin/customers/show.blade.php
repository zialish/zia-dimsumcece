@extends('layouts.admin.app')

@section('title', 'Detail Pelanggan | Dimsum Cece')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fs-3 mb-0">Detail Pelanggan</h1>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Informasi Pelanggan</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-secondary d-block">Nama Lengkap</small>
                    <strong>{{ $customer->first_name }} {{ $customer->last_name }}</strong>
                </div>
                <div class="col-md-6">
                    <small class="text-secondary d-block">Email</small>
                    <span>{{ $customer->email }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-secondary d-block">No. Telepon</small>
                    <span>{{ $customer->phone }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-secondary d-block">Alamat</small>
                    <span>{{ $customer->address ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    @if ($user)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Riwayat Pesanan Akun Terkait ({{ $orders->count() }})</h3>
                <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-primary">Lihat Profil User</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>#{{ $order->order_id }}</td>
                                <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td><span class="badge {{ $order->status_badge_class }}">{{ $order->status }}</span></td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn btn-sm btn-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-3">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
