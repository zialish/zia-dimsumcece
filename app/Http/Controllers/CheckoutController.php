<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Notifications\OrderConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $products = Product::whereIn(
            'product_id',
            array_keys($cart)
        )->get();

        $total = 0;

        foreach ($products as $product) {
            $total += $product->price * $cart[$product->product_id];
        }

        return view('guest.checkout', compact(
            'cart',
            'products',
            'total'
        ));
    }

    // Menyimpan pesanan
    public function store(Request $request)
    {
        $request->validate([
            'phone'            => 'required|string|max:20',
            'delivery_address' => 'required|string',
        ], [
            'phone.required'            => 'Nomor HP wajib diisi.',
            'delivery_address.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $order = DB::transaction(function () use ($cart, $request) {

            $total    = 0;
            $products = [];

            // Periksa stok dan hitung total pesanan
            foreach ($cart as $productId => $quantity) {
                $product = Product::where('product_id', $productId)
                    ->lockForUpdate()
                    ->first();

                if (! $product || $product->status !== 'Available') {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk yang sudah tidak tersedia.',
                    ]);
                }

                if ($quantity < 1 || $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok ' . $product->product_name . ' tidak mencukupi.',
                    ]);
                }

                $subtotal  = $product->price * $quantity;
                $total    += $subtotal;

                $products[] = [
                    'product'  => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            // Simpan data pesanan
            $order = Order::create([
                'user_id'          => Auth::id(),
                'phone'            => $request->phone,
                'delivery_address' => $request->delivery_address,
                'total_price'      => $total,
                'status'           => 'Pending',
            ]);

            // Simpan detail pesanan dan kurangi stok
            foreach ($products as $item) {
                OrderDetail::create([
                    'order_id'   => $order->order_id,
                    'product_id' => $item['product']->product_id,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['product']->price,
                    'subtotal'   => $item['subtotal'],
                ]);

                $item['product']->decrement(
                    'stock',
                    $item['quantity']
                );
            }

            return $order;
        });

        // Kosongkan keranjang setelah pesanan berhasil disimpan
        session()->forget('cart');

// Kirim email konfirmasi pesanan
        try {
            $order->load('orderDetails.product');

            Auth::user()->notify(new OrderConfirmation($order));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email konfirmasi pesanan: ' . $e->getMessage());

            return redirect()->route('cart.index')
                ->with('success', 'Pesanan berhasil dibuat, tetapi email konfirmasi gagal dikirim.');
        }

        return redirect()->route('cart.index')
            ->with('success', 'Pesanan berhasil dibuat! Email konfirmasi telah dikirim.');
    }
}
