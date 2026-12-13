@extends('layouts.guest.app')

@section('title', 'Login - Dimsum Cece')

@section('content')
    <div class="container py-5" style="max-width: 500px;">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <h2 class="text-center fw-bold mb-2">Login</h2>
                <p class="text-center text-secondary mb-4">
                    Masuk ke akun Dimsum Cece
                </p>

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                            placeholder="Masukkan email" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="text-end mb-4">
                        <a href="{{ route('password.request') }}" class="text-decoration-none">
                            Lupa Password?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        Login
                    </button>
                </form>


                <div class="mt-3">
                    <a href="{{ route('google.redirect') }}" class="google-login-btn">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google"
                            width="20" height="20">
                        <span>Login with Google</span>
                    </a>
                </div>

                <style>
                    .google-login-btn {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 12px;
                        width: 100%;
                        min-height: 52px;
                        background-color: #fff;
                        border: 1px solid #dadce0;
                        border-radius: 6px;
                        color: #3c4043;
                        font-size: 16px;
                        font-weight: 500;
                        text-decoration: none;
                        transition: background-color .2s ease;
                    }

                    .google-login-btn:hover {
                        background-color: #f8f9fa;
                        color: #3c4043;
                        border-color: #dadce0;
                    }

                    .google-login-btn:focus,
                    .google-login-btn:active {
                        background-color: #fff;
                        color: #3c4043;
                        box-shadow: 0 0 0 2px rgba(66, 133, 244, .2);
                    }
                </style>

                <p class="text-center mt-4 mb-0">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar di sini</a>
                </p>

                <div class="text-center mt-3">
                    <a href="{{ url('/') }}" class="text-secondary">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
