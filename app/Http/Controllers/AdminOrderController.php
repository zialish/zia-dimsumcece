<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));

        $ordersQuery = Order::with(['user', 'orderDetails'])
            ->latest('created_at');

        if ($status && in_array($status, Order::STATUSES, true)) {
            $ordersQuery->where('status', $status);
        }

        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search) {
                $query->where('order_id', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        $orders = $ordersQuery->paginate(12)->withQueryString();
        $statuses = Order::STATUSES;

        return view('admin.orders.index', compact('orders', 'statuses', 'status', 'search'));
    }

    public function show(string $id): View
    {
        $order = Order::with(['user', 'orderDetails.product'])
            ->where('order_id', $id)
            ->firstOrFail();

        $statuses = Order::STATUSES;

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ], [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in'       => 'Status pesanan tidak valid.',
        ]);

        $newStatus = $validated['status'];

        $result = DB::transaction(function () use ($id, $newStatus) {
            $order = Order::with('orderDetails')
                ->where('order_id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $order->status;

            if ($oldStatus === $newStatus) {
                return ['ok' => true, 'message' => 'Status pesanan tetap ' . $newStatus . '.'];
            }

            if ($oldStatus === Order::STATUS_CANCELLED) {
                return ['ok' => false, 'message' => 'Pesanan yang sudah dibatalkan tidak dapat diubah statusnya.'];
            }

            if ($oldStatus === Order::STATUS_COMPLETED && $newStatus === Order::STATUS_CANCELLED) {
                return ['ok' => false, 'message' => 'Pesanan yang sudah selesai tidak dapat dibatalkan.'];
            }

            // Kembalikan stok jika pesanan dibatalkan
            if ($newStatus === Order::STATUS_CANCELLED) {
                foreach ($order->orderDetails as $detail) {
                    $product = Product::where('product_id', $detail->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->increment('stock', $detail->quantity);
                    }
                }
            }

            $order->update(['status' => $newStatus]);

            return ['ok' => true, 'message' => 'Status pesanan #' . $order->order_id . ' berhasil diperbarui menjadi ' . $newStatus . '.'];
        });

        return redirect()->route('admin.orders.show', $id)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
