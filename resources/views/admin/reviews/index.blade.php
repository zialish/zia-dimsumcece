@extends('layouts.admin.app')

@section('title', 'Data Ulasan Produk | Dimsum Cece')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fs-3 mb-1">Data Ulasan Produk</h1>
            <p class="text-secondary mb-0">Kelola ulasan pelanggan dan status balasan Admin.</p>
        </div>

        <a href="{{ route('review-replies.index') }}" class="btn btn-primary">
            <i class="bi bi-chat-dots me-1"></i> Kelola Balasan Ulasan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Ulasan</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Produk</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Status Balasan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $review->customer_name }}</td>
                            <td>{{ $review->product->product_name ?? '-' }}</td>
                            <td>{{ $review->rating }}/5 ★</td>
                            <td>{{ $review->comment }}</td>
                            <td>
                                @if ($review->reply)
                                    <span class="badge text-bg-success">Sudah Dibalas</span>
                                @else
                                    <span class="badge text-bg-warning">Belum Dibalas</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('review-replies.index') }}" class="btn btn-info btn-sm text-white">
                                    <i class="bi bi-reply"></i> Balas
                                </a>

                                <a href="{{ route('reviews.edit', $review->review_id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ route('reviews.destroy', $review->review_id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus ulasan ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada ulasan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
