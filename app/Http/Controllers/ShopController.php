<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->query('search');
        $categoryId = $request->query('category');
        $sort       = $request->query('sort', 'newest');

        $products = Product::with('category')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->when($sort === 'price_asc',  fn($q) => $q->orderBy('price', 'asc'))
            ->when($sort === 'price_desc', fn($q) => $q->orderBy('price', 'desc'))
            ->when($sort === 'newest',     fn($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        $categories    = Category::withCount('products')->orderBy('name')->get();
        $totalProducts = Product::count();

        return view('shop.index', compact(
            'products', 'categories', 'totalProducts', 'search', 'categoryId', 'sort'
        ));
    }
}