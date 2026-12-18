<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = $request->query('category');

        $productsQuery = Product::with(['category', 'images'])
            ->where('status', 'Available')
            ->orderByDesc('product_id');

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $query->where('product_name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($selectedCategory !== null && $selectedCategory !== '') {
            $productsQuery->where('category_id', $selectedCategory);
        }

        $products = $productsQuery->get();

        $categories = Category::where('status', 'Active')
            ->orderBy('category_name')
            ->get();

        $reviews = Review::with(['product', 'reply'])
            ->latest()
            ->get();

        return view('guest.home', compact(
            'products',
            'categories',
            'reviews',
            'search',
            'selectedCategory'
        ));
    }
}
