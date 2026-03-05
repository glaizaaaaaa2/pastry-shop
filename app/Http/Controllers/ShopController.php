<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $featured = Product::query()->where('is_active', true)->latest()->take(6)->get();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('shop.home', compact('featured','categories'));
    }

    public function menu(Request $request)
    {
        $categoryId = $request->query('category');

        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        $products = Product::query()
            ->where('is_active', true)
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('shop.menu', compact('products','categories','categoryId'));
    }

    public function product(string $id)
    {
        $product = Product::query()->where('is_active', true)->findOrFail($id);
        return view('shop.product', compact('product'));
    }
}
