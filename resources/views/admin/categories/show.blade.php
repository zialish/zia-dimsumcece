@extends('layouts.admin.app')

@section('title', 'Detail Kategori | Dimsum Cece')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Detail Kategori: {{ $category->category_name }}</h1>
            <p class="text-secondary mb-0">Status:
                <span class="badge {{ $category->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">{{ $category->status }}</span>
            </p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Deskripsi</h5>
            <p class="mb-0 text-secondary">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Produk dalam Kategori Ini ({{ $category->products->count() }})</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($category->products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <span class="badge {{ $product->status === 'Available' ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $product->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('products.edit', $product->product_id) }}" class="btn btn-sm btn-warning">
                                    Edit Produk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-3">Belum ada produk pada kategori ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
