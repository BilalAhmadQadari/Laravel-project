<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;

class Website_Data_Collector_Service
{
    public function getContext(): string
    {
        $products = Product::with('category')
            ->get([
                'id',
                'name',
                'price',
                'description',
                'category_id',
            ]);

        $categories = Category::withCount('products')
            ->get(['id', 'name']);

        $productData = $products->map(function ($product) {
            return [
                'name' => $product->name,
                'price' => $product->price,
                'description' => $product->description,
                'category' => $product->category?->name ?? 'Uncategorized',
            ];
        });

        $categoryData = $categories->map(function ($category) {
            return [
                'name' => $category->name,
                'products_count' => $category->products_count,
            ];
        });

        return json_encode([
            'website_name' => 'Alhamzeh Online Store',
            'website_type' => 'Online general Store',
            'products' => $productData,
            'categories' => $categoryData,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
