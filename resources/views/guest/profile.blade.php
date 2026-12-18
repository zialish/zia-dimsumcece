@extends('layouts.guest.app')

@section('title', 'Profil Saya - Dimsum Cece')

@section('content')
    <div class="container py-5" style="min-height: 75vh;">
        <div class="mb-4">
            <span class="text-secondary">Beranda / Profil Saya</span>
            <h2 class="fw-bold mt-2" style="color: #8B3E24;">Profil Saya</h2>
            <p class="text-secondary">Kelola informasi akun, foto profil, dan keamanan passwordmu.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <!-- Kartu Foto Profil -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4" style="border: 1px solid #f0e4dc !important;">
                    <div class="mb-3 d-flex justify-content-center">
                        @if ($user->profile_photo_url)
                            <img src="{{ $user->profile_photo_url }}"
                                 alt="{{ $user->name }}"
                                 class="rounded-circle shadow-sm"
                                 style="width: 140px; height: 140px; object-fit: cover; border: 4px solid #FFF3E8;">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                 style="width: 140px; height: 140px; background-color: #FFF3E8; color: #8B3E24; font-size: 48px; font-weight: 700;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <h5 class="fw-bold mb-1" style="color: #713B26;">{{ $user->name }}</h5>
                    <p class="text-secondary small mb-2">{{ $user->email }}</p>
                    <div class="mb-3">
                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                            {{ $user->role }}
                        </span>
                    </div>

                    @if ($user->profile_photo)
                        <form action="{{ route('profile.photo.destroy') }}" method="POST"
                              onsubmit="return confirm('Hapus foto profil saat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="fas fa-trash-alt me-1"></i> Hapus Foto Profil
                            </button>
                        </form>
                    @endif

                    <hr class="my-4">

                    <div class="d-grid gap-2">
                        <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-warning rounded-pill fw-semibold" style="color: #8B3E24; border-color: #F5A623;">
                            <i class="fas fa-receipt me-2"></i> Riwayat Pesanan Saya
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-light rounded-pill text-secondary">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form Profil & Password -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="border: 1px solid #f0e4dc !important;">
                    <h5 class="fw-bold mb-4" style="color: #713B26;">Informasi Profil</h5>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="profile_photo" class="form-label fw-semibold">Foto Profil (Single File Upload)</label>
                            <input type="file" name="profile_photo" id="profile_photo"
                                   class="form-control @error('profile_photo') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp">
                            @error('profile_photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-secondary">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Nomor HP</label>
                            <input type="text" name="phone" id="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Contoh: 081234567890">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">Alamat Lengkap</label>
                            <textarea name="address" id="address" rows="3"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="Alamat pengiriman default">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-white" style="background-color: #F5A623; border-color: #F5A623;">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan Profil
                        </button>
                    </form>
                </div>

                <!-- Ubah Password -->
                <div class="card border-0 shadow-sm rounded-4 p-4" style="border: 1px solid #f0e4dc !important;">
                    <h5 class="fw-bold mb-4" style="color: #713B26;">Ubah Password</h5>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Password Lama</label>
                            <input type="password" name="current_password" id="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password Baru</label>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror" minlength="8" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-secondary">Minimal 8 karakter.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       class="form-control" minlength="8" required>
                            </div>
                        </div>

                        <button type="submit" class="btn rounded-pill px-4 fw-bold text-white" style="background-color: #8B3E24; border-color: #8B3E24;">
                            <i class="fas fa-key me-2"></i> Perbarui Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
