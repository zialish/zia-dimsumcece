<footer id="kontak" class="py-0 pt-6 bg-1000 text-light">
    <div class="container">
        <div class="row justify-content-between g-4 pb-5">
            <div class="col-lg-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Dimsum Cece" style="height: 48px; width: auto;">
                    <span class="fs-3 fw-bold ms-2 text-white">Dimsum Cece</span>
                </div>
                <p class="text-200 mb-3">
                    Menyajikan aneka dimsum rumahan yang lembut, gurih, dan halal dengan bahan pilihan berkualitas.
                </p>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h5 class="lh-lg fw-bold text-white">MENU</h5>
                <ul class="list-unstyled mb-0">
                    <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ url('/') }}">Beranda</a></li>
                    <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ url('/#menu') }}">Menu Dimsum</a></li>
                    <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ url('/#tentang') }}">Tentang Kami</a></li>
                    <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ url('/#ulasan-pelanggan') }}">Ulasan</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <h5 class="lh-lg fw-bold text-white">AKUN & LAYANAN</h5>
                <ul class="list-unstyled mb-0">
                    <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                    @auth
                        <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                        <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ route('customer.orders.index') }}">Riwayat Pesanan</a></li>
                        <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ route('reviews.create') }}">Tulis Ulasan</a></li>
                    @else
                        <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ route('login') }}">Login Pelanggan</a></li>
                        <li class="lh-lg"><a class="text-200 text-decoration-none" href="{{ route('register') }}">Daftar Akun</a></li>
                    @endauth
                </ul>
            </div>

            <div class="col-md-4 col-lg-3">
                <h5 class="lh-lg fw-bold text-white">KONTAK</h5>
                <ul class="list-unstyled text-200 mb-0">
                    <li class="lh-lg"><i class="fas fa-map-marker-alt me-2 text-warning"></i>Pekanbaru, Riau</li>
                    <li class="lh-lg"><i class="fas fa-clock me-2 text-warning"></i>Buka Setiap Hari: 09.00 - 21.00</li>
                    <li class="lh-lg"><i class="fas fa-envelope me-2 text-warning"></i>dimsumcece@example.com</li>
                </ul>
            </div>
        </div>

        <hr class="border border-800 my-0" />
        <div class="row flex-center py-3">
            <div class="col-md-6">
                <p class="text-200 text-center text-md-start mb-0">
                    &copy; {{ date('Y') }} Dimsum Cece. All rights reserved.
                </p>
            </div>
            <div class="col-md-6">
                <p class="text-200 text-center text-md-end mb-0">
                    Cita Rasa Dimsum Pilihan Keluarga
                </p>
            </div>
        </div>
    </div>
</footer>
