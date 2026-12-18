<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with('product', 'reply', 'user')
            ->latest()
            ->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function create(Request $request): View
    {
        $products = Product::where('status', 'Available')
            ->orderBy('product_name')
            ->get();

        $selectedProductId = $request->query('product_id');

        return view('guest.reviews.create', compact('products', 'selectedProductId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                Rule::exists('products', 'product_id')->where('status', 'Available'),
            ],
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'required|string|min:3|max:1000',
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists'   => 'Produk tidak valid atau sedang tidak tersedia.',
            'rating.required'     => 'Rating wajib dipilih.',
            'rating.integer'      => 'Rating harus berupa angka.',
            'rating.min'          => 'Rating minimal 1 bintang.',
            'rating.max'          => 'Rating maksimal 5 bintang.',
            'comment.required'    => 'Komentar ulasan wajib diisi.',
            'comment.min'         => 'Komentar minimal 3 karakter.',
            'comment.max'         => 'Komentar maksimal 1000 karakter.',
        ]);

        $user = Auth::user();

        Review::create([
            'product_id'    => $validated['product_id'],
            'user_id'       => $user->id,
            'customer_name' => $user->name,
            'rating'        => (int) $validated['rating'],
            'comment'       => trim($validated['comment']),
        ]);

        return redirect('/#ulasan-pelanggan')
            ->with('success', 'Terima kasih! Ulasan kamu berhasil dikirim.');
    }

    public function edit(string $id): View
    {
        $review = Review::findOrFail($id);

        $products = Product::orderBy('product_name')->get();

        return view('admin.reviews.edit', compact('review', 'products'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'product_id'    => 'required|exists:products,product_id',
            'customer_name' => 'required|string|max:255',
            'rating'        => 'required|integer|min:1|max:5',
            'comment'       => 'required|string|max:1000',
        ]);

        $review = Review::findOrFail($id);

        $review->update([
            'product_id'    => $validated['product_id'],
            'customer_name' => trim($validated['customer_name']),
            'rating'        => (int) $validated['rating'],
            'comment'       => trim($validated['comment']),
        ]);

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil diperbarui!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil dihapus!');
    }
}
