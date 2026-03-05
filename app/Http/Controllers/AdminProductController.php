<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\IdGenerator;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('name')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:160'],
            'category_id' => ['required','string','exists:categories,id'],
            'price' => ['required','numeric','min:0'],
            'stock_qty' => ['required','integer','min:0'],
            'description' => ['nullable','string'],
            'image_url' => ['nullable','string','max:255'],
            'is_active' => ['nullable','boolean'],
        ]);

        $p = new Product();
        $p->id = IdGenerator::prefixed('products', 'PRD', 4);
        $p->fill($data);
        $p->is_active = $request->boolean('is_active', true);
        $p->save();

        return redirect()->route('admin.products.index')->with('toast', 'Product created.');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => ['required','string','max:160'],
            'category_id' => ['required','string','exists:categories,id'],
            'price' => ['required','numeric','min:0'],
            'stock_qty' => ['required','integer','min:0'],
            'description' => ['nullable','string'],
            'image_url' => ['nullable','string','max:255'],
            'is_active' => ['nullable','boolean'],
        ]);

        $product->fill($data);
        $product->is_active = $request->boolean('is_active', true);
        $product->save();

        return redirect()->route('admin.products.index')->with('toast', 'Product updated.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('toast', 'Product deleted.');
    }
}
