<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('orderDetails.product')
            ->where('user_id', Auth::id())
            ->latest('created_at')
            ->paginate(10);

        return view('guest.orders.index', compact('orders'));
    }

    public function show(string $id): View
    {
        $order = Order::with('orderDetails.product')
            ->where('order_id', $id)
            ->firstOrFail();

        abort_if($order->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke pesanan ini.');

        return view('guest.orders.show', compact('order'));
    }
}
