@extends('layouts.admin.app')

@section('title', 'Detail Pengguna | Dimsum Cece')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fs-3 mb-0">Detail Pengguna: {{ $user->name }}</h1>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center gap-4">
                @if ($user->profile_photo_url)
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                         class="rounded-circle shadow-sm" style="width: 90px; height: 90px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                         style="width: 90px; height: 90px; font-size: 32px; font-weight: 700;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <p class="text-secondary mb-1">{{ $user->email }}</p>
                    <span class="badge {{ $user->isAdmin() ? 'text-bg-danger' : 'text-bg-success' }}">
                        {{ $user->role ?: 'Belum diatur' }}
                    </span>
                </div>
            </div>

            <hr>

            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-secondary d-block">Nomor HP</small>
                    <span>{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary d-block">Alamat</small>
                    <span>{{ $user->address ?? '-' }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary d-block">Terdaftar Sejak</small>
                    <span>{{ $user->created_at?->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Riwayat Pesanan Pengguna ({{ $user->orders->count() }})</h3>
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
                    @forelse ($user->orders as $order)
                        <tr>
                            <td>#{{ $order->order_id }}</td>
                            <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $order->status_badge_class }}">{{ $order->status }}</span></td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn btn-sm btn-primary">
                                    Detail Pesanan
                                </a>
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
</div>
@endsection
