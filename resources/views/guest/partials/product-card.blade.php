@php
    $gallery = $product->gallery_images;
    $primaryImage = $gallery->first();
    $modalId = 'productModal-' . $product->product_id;
    $carouselId = 'productCarousel-' . $product->product_id;
@endphp

<div class="col-12 col-sm-6 col-lg-4 col-xl-3">
    <div class="card h-100 rounded-4 border shadow-sm overflow-hidden">
        <div class="position-relative p-3">
            @if ($primaryImage)
                <img src="{{ asset('storage/' . $primaryImage) }}"
                     alt="{{ $product->product_name }}"
                     class="img-fluid rounded-3 w-100"
                     style="height: 190px; object-fit: cover; cursor: pointer;"
                     data-bs-toggle="modal"
                     data-bs-target="#{{ $modalId }}">
            @else
                <div class="d-flex align-items-center justify-content-center bg-light rounded-3"
                     style="height: 190px; cursor: pointer;"
                     data-bs-toggle="modal"
                     data-bs-target="#{{ $modalId }}">
                    <span class="text-secondary">Belum ada foto</span>
                </div>
            @endif

            @if ($gallery->count() > 1)
                <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 end-0 m-4 rounded-pill px-2 py-1">
                    <i class="fas fa-images me-1"></i> {{ $gallery->count() }} Foto
                </span>
            @endif
        </div>

        <div class="card-body d-flex flex-column p-3 pt-0">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <span class="badge bg-soft-warning text-cece">
                    {{ $product->category->category_name ?? 'Tanpa Kategori' }}
                </span>
                <small class="text-secondary fw-semibold">
                    Stok: {{ $product->stock }}
                </small>
            </div>

            <h5 class="fw-bold mb-2">
                <a href="#" class="text-decoration-none text-dark" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                    {{ $product->product_name }}
                </a>
            </h5>

            <p class="text-secondary small mb-3">
                {{ \Illuminate\Support\Str::limit($product->description ?? 'Dimsum lezat Dimsum Cece', 80) }}
            </p>

            <h5 class="fw-bold text-danger mt-auto mb-2">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </h5>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge rounded-pill {{ $product->stock > 0 ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                    {{ $product->stock > 0 ? 'Tersedia' : 'Stok Habis' }}
                </span>

                <button type="button"
                        class="btn btn-link btn-sm text-decoration-none p-0 fw-semibold"
                        style="color: #8B3E24;"
                        data-bs-toggle="modal"
                        data-bs-target="#{{ $modalId }}">
                    Detail &amp; Foto →
                </button>
            </div>

            @if ($product->stock > 0)
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->product_id }}">

                    <button type="submit" class="btn btn-warning w-100 rounded-pill text-white fw-semibold">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Tambah ke Keranjang
                    </button>
                </form>
            @else
                <button type="button" class="btn btn-secondary w-100 rounded-pill" disabled>
                    Stok Habis
                </button>
            @endif
        </div>
    </div>
</div>

<!-- Modal Detail Produk & Galeri Multiple Gambar -->
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="{{ $modalId }}Label" style="color: #8B3E24;">
                    {{ $product->product_name }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6">
                        @if ($gallery->isNotEmpty())
                            <div id="{{ $carouselId }}" class="carousel slide" data-bs-ride="false">
                                <div class="carousel-inner rounded-3 overflow-hidden border">
                                    @foreach ($gallery as $index => $imgPath)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $imgPath) }}"
                                                 class="d-block w-100"
                                                 alt="{{ $product->product_name }} - Foto {{ $index + 1 }}"
                                                 style="height: 280px; object-fit: cover;">
                                        </div>
                                    @endforeach
                                </div>
                                @if ($gallery->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                                        <span class="visually-hidden">Sebelumnya</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                                        <span class="visually-hidden">Berikutnya</span>
                                    </button>
                                @endif
                            </div>

                            @if ($gallery->count() > 1)
                                <div class="d-flex gap-2 mt-2 flex-wrap">
                                    @foreach ($gallery as $index => $imgPath)
                                        <button type="button"
                                                class="p-0 border rounded-2 overflow-hidden bg-transparent"
                                                data-bs-target="#{{ $carouselId }}"
                                                data-bs-slide-to="{{ $index }}"
                                                aria-label="Foto {{ $index + 1 }}">
                                            <img src="{{ asset('storage/' . $imgPath) }}"
                                                 alt="Thumbnail {{ $index + 1 }}"
                                                 style="width: 54px; height: 54px; object-fit: cover;">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light rounded-3" style="height: 280px;">
                                <span class="text-secondary">Belum ada foto produk</span>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <span class="badge bg-soft-warning text-cece mb-2">
                            {{ $product->category->category_name ?? 'Tanpa Kategori' }}
                        </span>
                        <h4 class="fw-bold mb-2" style="color: #713B26;">{{ $product->product_name }}</h4>
                        <h4 class="fw-bold text-danger mb-3">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h4>
                        <p class="text-secondary mb-3">
                            {{ $product->description ?? 'Dimsum lezat dengan cita rasa autentik Dimsum Cece.' }}
                        </p>

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="badge rounded-pill {{ $product->stock > 0 ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                                {{ $product->stock > 0 ? 'Tersedia' : 'Stok Habis' }}
                            </span>
                            <span class="text-secondary fw-semibold">Stok tersisa: {{ $product->stock }}</span>
                        </div>

                        @if ($product->stock > 0)
                            <form action="{{ route('cart.store') }}" method="POST" class="d-flex gap-2 align-items-center">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->product_id }}">
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                       class="form-control" style="width: 85px;" aria-label="Jumlah">
                                <button type="submit" class="btn btn-warning flex-grow-1 rounded-pill text-white fw-semibold">
                                    <i class="fas fa-shopping-cart me-2"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn btn-secondary w-100 rounded-pill" disabled>
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
