@extends('layouts.guest.app')

@section('title', 'Lupa Password - Dimsum Cece')

@section('content')
    <div class="container py-5" style="max-width: 500px;">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <h2 class="text-center fw-bold mb-2">Lupa Password</h2>
                <p class="text-center text-secondary mb-4">
                    Masukkan email akun Dimsum Cece kamu.
                    Kami akan menyiapkan tautan untuk reset password.
                </p>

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

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="Masukkan email terdaftar"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        Kirim Tautan Reset
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
@endsection
