<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = $this->hydrate($cart);

        return view('shop.cart', [
            'items' => $items,
            'totals' => $this->totals($items),
        ]);
    }

    public function add(Request $request, string $productId)
    {
        $product = Product::findOrFail($productId);
        $qty = max(1, (int) $request->input('qty', 1));

        $cart = $request->session()->get('cart', []);
        $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
        $request->session()->put('cart', $cart);

        return back()->with('toast', 'Added to cart.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'qty' => ['required','array'],
        ]);

        $cart = $request->session()->get('cart', []);
        foreach ($data['qty'] as $productId => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId] = min($qty, 99);
            }
        }

        $request->session()->put('cart', $cart);
        return back()->with('toast', 'Cart updated.');
    }

    public function remove(Request $request, string $productId)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$productId]);
        $request->session()->put('cart', $cart);

        return back()->with('toast', 'Removed from cart.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return back()->with('toast', 'Cart cleared.');
    }

    private function hydrate(array $cart): array
    {
        if (!$cart) return [];

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = [];
        foreach ($cart as $id => $qty) {
            if (!$products->has($id)) continue;
            $p = $products[$id];
            $items[] = [
                'product' => $p,
                'qty' => (int) $qty,
                'line_total' => (float) $p->price * (int) $qty,
            ];
        }
        return $items;
    }

    private function totals(array $items): array
    {
        $subtotal = 0.0;
        foreach ($items as $it) $subtotal += $it['line_total'];

        return [
            'subtotal' => $subtotal,
            'grand_total' => $subtotal,
        ];
    }
}
