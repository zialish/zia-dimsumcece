<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        $products = Product::whereIn(
            'product_id',
            array_keys($cart)
        )->get();

        $total = 0;

        foreach ($products as $product) {
            $total += $product->price * $cart[$product->product_id];
        }

        return view('guest.cart', compact('cart', 'products', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,product_id',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->status !== 'Available' || $product->stock < 1) {
            return back()->with('error', 'Produk sedang tidak tersedia.');
        }

        $cart = session()->get('cart', []);
        $id   = $product->product_id;

        $quantity = ($cart[$id] ?? 0) + 1;

        if ($quantity > $product->stock) {
            return back()->with('error', 'Jumlah produk melebihi stok tersedia.');
        }

        $cart[$id] = $quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if (! isset($cart[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $cart[$id] = $request->quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
