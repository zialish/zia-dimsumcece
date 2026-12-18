<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts     = Product::count();
        $availableProducts = Product::where('status', 'Available')->where('stock', '>', 0)->count();

        $totalCategories  = Category::count();
        $activeCategories = Category::where('status', 'Active')->count();

        $totalCustomerUsers = User::whereRaw('LOWER(role) = ?', ['pelanggan'])->count();
        $totalCustomersData = Customer::count();
        $totalCustomers     = max($totalCustomerUsers, $totalCustomersData);

        $totalOrders     = Order::count();
        $pendingOrders   = Order::where('status', Order::STATUS_PENDING)->count();
        $completedOrders = Order::where('status', Order::STATUS_COMPLETED)->count();

        $totalRevenue = (float) Order::where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_price');
        $completedRevenue = (float) Order::where('status', Order::STATUS_COMPLETED)
            ->sum('total_price');

        $orderStatusStats = [];
        foreach (Order::STATUSES as $status) {
            $orderStatusStats[$status] = Order::where('status', $status)->count();
        }

        $recentOrders = Order::with('user')
            ->latest('created_at')
            ->take(6)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        $recentReviews = Review::with(['product', 'reply'])
            ->latest('created_at')
            ->take(5)
            ->get();

        // Grafik pesanan & pendapatan 7 hari terakhir dari database
        $chartLabels   = [];
        $chartOrders   = [];
        $chartRevenues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('d M');

            $dayQuery = Order::whereDate('created_at', $date)
                ->where('status', '!=', Order::STATUS_CANCELLED);

            $chartOrders[]   = (clone $dayQuery)->count();
            $chartRevenues[] = (float) (clone $dayQuery)->sum('total_price');
        }

        return view('admin.dashboard', compact(
            'totalProducts',
            'availableProducts',
            'totalCategories',
            'activeCategories',
            'totalCustomers',
            'totalCustomerUsers',
            'totalCustomersData',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalRevenue',
            'completedRevenue',
            'orderStatusStats',
            'recentOrders',
            'lowStockProducts',
            'recentReviews',
            'chartLabels',
            'chartOrders',
            'chartRevenues'
        ));
    }
}
