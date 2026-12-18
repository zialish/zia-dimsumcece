<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index(): View
    {
        $cart = session()->get('cart', []);

        $products = Product::with('images')
            ->whereIn('product_id', array_keys($cart))
            ->get()
            ->keyBy('product_id');

        // Bersihkan item yang sudah dihapus dari database
        $cleanedCart = [];
        $removedNotice = false;

        foreach ($cart as $productId => $qty) {
            if ($products->has($productId)) {
                $cleanedCart[$productId] = (int) $qty;
            } else {
                $removedNotice = true;
            }
        }

        if ($removedNotice) {
            session()->put('cart', $cleanedCart);
            session()->flash('error', 'Beberapa produk di keranjang sudah tidak tersedia dan dihapus.');
        }

        $cart = $cleanedCart;
        $cartProducts = $products->values();

        $total = 0;
        $hasUnavailableItem = false;

        foreach ($cartProducts as $product) {
            $qty = $cart[$product->product_id] ?? 0;
            $total += $product->price * $qty;

            if ($product->status !== 'Available' || $product->stock < $qty || $product->stock < 1) {
                $hasUnavailableItem = true;
            }
        }

        return view('guest.cart', [
            'cart'               => $cart,
            'products'           => $cartProducts,
            'total'              => $total,
            'hasUnavailableItem' => $hasUnavailableItem,
        ]);
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,product_id',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->status !== 'Available' || $product->stock < 1) {
            return back()->with('error', 'Produk sedang tidak tersedia.');
        }

        $cart = session()->get('cart', []);
        $id   = $product->product_id;
        $addQty = (int) ($request->input('quantity', 1));

        $quantity = ($cart[$id] ?? 0) + $addQty;

        if ($quantity > $product->stock) {
            return back()->with('error', 'Jumlah produk melebihi stok tersedia (sisa stok: ' . $product->stock . ').');
        }

        $cart[$id] = $quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ], [
            'quantity.required' => 'Jumlah produk wajib diisi.',
            'quantity.integer'  => 'Jumlah produk harus berupa angka.',
            'quantity.min'      => 'Jumlah produk minimal 1.',
        ]);

        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if (! isset($cart[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        if ($product->status !== 'Available' || $product->stock < 1) {
            return back()->with('error', 'Produk ' . $product->product_name . ' sedang tidak tersedia. Silakan hapus dari keranjang.');
        }

        if ((int) $request->quantity > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (sisa stok: ' . $product->stock . ').');
        }

        $cart[$id] = (int) $request->quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy($id): RedirectResponse
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
