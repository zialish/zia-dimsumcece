<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewReplyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama pelanggan & pencarian/filter produk
Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/home', function () {
    return redirect('/');
});

Route::get('/home-welcome', function () {
    return view('guest.home-welcome');
})->name('home');

// Autentikasi
Route::view('/auth', 'guest.login')->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

Route::view('/register', 'guest.register')->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::view('/forgot-password', 'guest.forgot-password')->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

Route::view('/reset-password', 'guest.reset-password')->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

// Keranjang Belanja (Session)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'store'])->name('cart.store');
Route::put('/keranjang/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

// Fitur yang memerlukan login (Pelanggan & Admin)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Profil Pengguna (Single File Upload)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profil/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

    // Riwayat Pesanan Pelanggan
    Route::get('/pesanan-saya', [CustomerOrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/pesanan-saya/{id}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');

    // Ulasan Produk oleh Pelanggan
    Route::get('/ulasan', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
});

// Panel Admin (Wajib Login & Role Admin)
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Manajemen Produk & Multiple Gambar
    Route::resource('products', ProductController::class);
    Route::delete('/products/{product}/images/{image}', [ProductController::class, 'destroyImage'])
        ->name('products.images.destroy');
    Route::patch('/products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])
        ->name('products.images.primary');

    // Manajemen Kategori, Pelanggan, Pengguna
    Route::resource('categories', CategoryController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('users', UserController::class);

    // Manajemen Pesanan
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');

    // Manajemen Ulasan & Balasan Admin
    Route::get('/admin/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/admin/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/admin/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/admin/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/admin/balasan-ulasan', [ReviewReplyController::class, 'index'])->name('review-replies.index');
    Route::post('/admin/balasan-ulasan/{reviewId}', [ReviewReplyController::class, 'store'])->name('review-replies.store');
    Route::put('/admin/balasan-ulasan/{id}', [ReviewReplyController::class, 'update'])->name('review-replies.update');
    Route::delete('/admin/balasan-ulasan/{id}', [ReviewReplyController::class, 'destroy'])->name('review-replies.destroy');
});
