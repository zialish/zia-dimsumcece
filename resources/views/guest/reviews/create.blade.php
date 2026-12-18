@extends('layouts.guest.app')

@section('title', 'Tulis Ulasan Produk - Dimsum Cece')

@section('content')
    <div class="container py-5" style="max-width: 680px; min-height: 75vh;">
        <div class="mb-4">
            <span class="text-secondary">Beranda / Ulasan / Tambah Ulasan</span>
            <h2 class="fw-bold mt-2" style="color: #8B3E24;">Tambah Ulasan Produk</h2>
            <p class="text-secondary">Bagikan pengalamanmu menikmati menu Dimsum Cece.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 p-4" style="border: 1px solid #f0e4dc !important;">
            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Pelanggan</label>
                    <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}" readonly>
                    <small class="text-secondary">Nama diambil otomatis dari akun yang sedang login.</small>
                </div>

                <div class="mb-3">
                    <label for="product_id" class="form-label fw-semibold">Produk</label>
                    <select name="product_id" id="product_id"
                            class="form-select @error('product_id') is-invalid @enderror" required>
                        <option value="">Pilih Produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->product_id }}"
                                {{ old('product_id', $selectedProductId ?? '') == $product->product_id ? 'selected' : '' }}>
                                {{ $product->product_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="rating" class="form-label fw-semibold">Rating</label>
                    <select name="rating" id="rating"
                            class="form-select @error('rating') is-invalid @enderror" required>
                        <option value="">Pilih Rating</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                                {{ str_repeat('★', $i) . str_repeat('☆', 5 - $i) }} ({{ $i }} / 5)
                            </option>
                        @endfor
                    </select>
                    @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="comment" class="form-label fw-semibold">Komentar</label>
                    <textarea name="comment" id="comment"
                              class="form-control @error('comment') is-invalid @enderror"
                              rows="4" placeholder="Ceritakan rasa dan kualitas dimsum yang kamu nikmati..."
                              required>{{ old('comment') }}</textarea>
                    @error('comment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-white" style="background-color: #F5A623; border-color: #F5A623;">
                        Kirim Ulasan
                    </button>
                    <a href="{{ url('/#ulasan-pelanggan') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
