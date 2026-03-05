<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::orderByDesc('created_at')->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(string $id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $data = $request->validate([
            'status' => ['required','in:pending,processing,completed,cancelled'],
        ]);

        $order->status = $data['status'];
        $order->save();

        return back()->with('toast', 'Order status updated.');
    }
}
