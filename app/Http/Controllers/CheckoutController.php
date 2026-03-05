<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        if (!$cart) return redirect()->route('cart.index')->with('toast', 'Your cart is empty.');

        $items = $this->hydrate($cart);
        $totals = $this->totals($items);

        return view('shop.checkout', compact('items','totals'));
    }

    public function place(Request $request)
    {
        $request->validate([
            'customer_name' => ['required','string','max:120'],
            'customer_phone' => ['nullable','string','max:40'],
            'customer_address' => ['required','string','max:255'],
            'notes' => ['nullable','string','max:500'],
        ]);

        $cart = $request->session()->get('cart', []);
        if (!$cart) return redirect()->route('cart.index')->with('toast', 'Your cart is empty.');

        $items = $this->hydrate($cart);
        if (!$items) return redirect()->route('cart.index')->with('toast', 'Your cart is empty.');

        $totals = $this->totals($items);

        DB::transaction(function () use ($request, $items, $totals) {
            $dateYmd = Carbon::now()->format('Ymd');

            $order = new Order();
            $order->id = IdGenerator::daily('orders', 'ORD', $dateYmd, 3);
            $order->user_id = $request->user()?->id;
            $order->customer_name = $request->input('customer_name');
            $order->customer_phone = $request->input('customer_phone');
            $order->customer_address = $request->input('customer_address');
            $order->notes = $request->input('notes');
            $order->status = 'pending';
            $order->subtotal = $totals['subtotal'];
            $order->grand_total = $totals['grand_total'];
            $order->save();

            foreach ($items as $it) {
                /** @var \App\Models\Product $p */
                $p = $it['product'];

                // decrement stock safely
                $p->stock_qty = max(0, (int)$p->stock_qty - (int)$it['qty']);
                $p->save();

                $oi = new OrderItem();
                $oi->id = IdGenerator::prefixed('order_items', 'ITM', 5);
                $oi->order_id = $order->id;
                $oi->product_id = $p->id;
                $oi->product_name = $p->name;
                $oi->unit_price = $p->price;
                $oi->qty = $it['qty'];
                $oi->line_total = $it['line_total'];
                $oi->save();
            }
        });

        $request->session()->forget('cart');
        return redirect()->route('shop.home')->with('toast', 'Order placed!');
    }

    private function hydrate(array $cart): array
    {
        $products = Product::query()->whereIn('id', array_keys($cart))->where('is_active', true)->get()->keyBy('id');

        $items = [];
        foreach ($cart as $id => $qty) {
            if (!$products->has($id)) continue;
            $p = $products[$id];
            $qty = max(1, (int)$qty);
            $items[] = [
                'product' => $p,
                'qty' => $qty,
                'line_total' => (float) $p->price * $qty,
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
