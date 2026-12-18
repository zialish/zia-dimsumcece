@extends('layouts.admin.app')

@section('title', 'Data Produk | Dimsum Cece')

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="fs-3 mb-1">Data Produk</h1>
                <p class="text-secondary mb-0">Kelola produk dan galeri foto Dimsum Cece</p>
            </div>

            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Produk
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

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Produk</h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            @php
                                $gallery = $product->gallery_images;
                                $primary = $gallery->first();
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($primary)
                                        <div class="position-relative d-inline-block">
                                            <img src="{{ asset('storage/' . $primary) }}"
                                                alt="{{ $product->product_name }}" width="70" height="70"
                                                style="object-fit: cover; border-radius: 8px;">
                                            @if ($gallery->count() > 1)
                                                <span class="badge text-bg-dark position-absolute bottom-0 end-0">
                                                    +{{ $gallery->count() - 1 }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-secondary">Belum ada foto</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $product->product_name }}</td>
                                <td>{{ $product->category->category_name ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($product->description ?? '-', 60) }}</td>
                                <td class="text-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <span
                                        class="badge {{ $product->status === 'Available' ? 'text-bg-success' : 'text-bg-danger' }}">
                                        {{ $product->status }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('products.edit', $product->product_id) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->product_id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-secondary py-4">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
