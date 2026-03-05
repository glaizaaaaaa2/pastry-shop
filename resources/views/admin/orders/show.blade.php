@extends('layouts.app', ['title' => 'Order ' . $order->id])

@section('content')
<div class="row-between fade-in">
    <div>
        <h1 class="h1">Order {{ $order->id }}</h1>
        <div class="muted">Placed: {{ $order->created_at?->format('Y-m-d H:i') }}</div>
    </div>
    <a class="btn btn-ghost" href="{{ route('admin.orders.index') }}">Back</a>
</div>

<div class="grid grid-2" style="margin-top:16px">
    <div class="card">
        <h2 class="h2">Customer</h2>
        <div class="muted">{{ $order->customer_name }}</div>
        <div class="muted">{{ $order->customer_phone }}</div>
        <div style="margin-top:8px">{{ $order->customer_address }}</div>
        @if($order->notes)
            <div style="margin-top:10px" class="muted">Notes: {{ $order->notes }}</div>
        @endif

        <div style="margin-top:14px">
            <div class="muted">Status</div>
            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="row" style="margin-top:6px">
                @csrf
                <select class="input" name="status">
                    @foreach(['pending','processing','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                <button class="btn" type="submit">Update</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2 class="h2">Items</h2>
        <div class="summary">
            @foreach($order->items as $it)
                <div class="summary-row">
                    <div>
                        <div class="t-title">{{ $it->product_name }}</div>
                        <div class="muted">₱{{ number_format($it->unit_price, 2) }} × {{ $it->qty }}</div>
                    </div>
                    <div class="t-money">₱{{ number_format($it->line_total, 2) }}</div>
                </div>
            @endforeach
        </div>

        <div class="summary-total">
            <div class="muted">Total</div>
            <div class="price">₱{{ number_format($order->grand_total, 2) }}</div>
        </div>
    </div>
</div>
@endsection
