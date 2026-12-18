@extends('layouts.admin.app')

@section('title', 'Edit Produk | Dimsum Cece')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="fs-3">Edit Produk</h1>
        <p class="text-secondary">Perbarui informasi produk dan kelola galeri foto Dimsum Cece.</p>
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

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input kamu:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Form Edit Produk</h3>
        </div>

        <form action="{{ route('products.update', $product->product_id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="mb-3">
                    <label for="product_name" class="form-label">Nama Produk</label>
                    <input type="text" name="product_name" id="product_name"
                           class="form-control @error('product_name') is-invalid @enderror"
                           value="{{ old('product_name', $product->product_name) }}" required>
                    @error('product_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}"
                                {{ old('category_id', $product->category_id) == $category->category_id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="images" class="form-label">Tambah Foto Baru (Multiple File Upload)</label>
                    <input type="file" name="images[]" id="images" multiple
                           class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/webp">
                    @error('images')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-secondary">Pilih satu atau beberapa foto untuk ditambahkan ke galeri produk. Maksimal 5 MB per gambar.</small>
                </div>

                @if ($product->images->isNotEmpty())
                    <div class="mb-3">
                        <label class="form-label d-block">Centang Foto yang Ingin Dihapus Saat Simpan (Opsional)</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($product->images as $img)
                                <label class="border rounded p-2 text-center" style="cursor: pointer; width: 130px;">
                                    <img src="{{ asset('storage/' . $img->image_path) }}"
                                         alt="{{ $product->product_name }}"
                                         class="rounded mb-2"
                                         style="width: 100%; height: 90px; object-fit: cover;">
                                    <div class="form-check d-flex justify-content-center align-items-center gap-1">
                                        <input class="form-check-input" type="checkbox"
                                               name="delete_images[]" value="{{ $img->image_id }}">
                                        <span class="small text-danger">Hapus</span>
                                    </div>
                                    @if ($img->is_primary)
                                        <span class="badge text-bg-primary mt-1">Utama</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="price" class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" id="price" min="0" step="0.01"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $product->price) }}" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="stock" class="form-label">Stok</label>
                        <input type="number" name="stock" id="stock" min="0"
                               class="form-control @error('stock') is-invalid @enderror"
                               value="{{ old('stock', $product->stock) }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Available"
                                {{ old('status', $product->status) == 'Available' ? 'selected' : '' }}>
                                Available
                            </option>
                            <option value="Unavailable"
                                {{ old('status', $product->status) == 'Unavailable' ? 'selected' : '' }}>
                                Unavailable
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>

    <!-- Manajemen Galeri Gambar Cepat -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Galeri Gambar Produk ({{ $product->images->count() }})</h3>
        </div>
        <div class="card-body">
            @if ($product->images->isEmpty())
                <p class="text-secondary mb-0">Belum ada gambar yang tersimpan untuk produk ini.</p>
            @else
                <div class="row g-3">
                    @foreach ($product->images as $img)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card h-100 border">
                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                     alt="{{ $product->product_name }}"
                                     class="card-img-top"
                                     style="height: 150px; object-fit: cover;">
                                <div class="card-body p-2 text-center">
                                    @if ($img->is_primary)
                                        <span class="badge text-bg-primary d-block mb-2">Gambar Utama</span>
                                    @else
                                        <form action="{{ route('products.images.primary', [$product->product_id, $img->image_id]) }}"
                                              method="POST" class="mb-2">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                                Jadikan Utama
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('products.images.destroy', [$product->product_id, $img->image_id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus gambar ini dari produk?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                            <i class="bi bi-trash"></i> Hapus Gambar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
