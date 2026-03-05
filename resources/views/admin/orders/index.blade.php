@extends('layouts.app', ['title' => 'Orders'])

@section('content')
<div class="row-between fade-in">
    <div>
        <h1 class="h1">Orders</h1>
        <div class="muted">Track checkout activity.</div>
    </div>
</div>

<div class="card" style="margin-top:16px">
    <div class="table">
        <div class="trow thead"><div>ID</div><div>Customer</div><div>Status</div><div>Total</div><div>Created</div><div></div></div>
        @foreach($orders as $o)
            <div class="trow">
                <div class="t-title">{{ $o->id }}</div>
                <div>{{ $o->customer_name }}</div>
                <div><span class="pill">{{ $o->status }}</span></div>
                <div class="t-money">₱{{ number_format($o->grand_total, 2) }}</div>
                <div class="muted">{{ $o->created_at?->format('Y-m-d H:i') }}</div>
                <div><a class="link" href="{{ route('admin.orders.show', $o->id) }}">View</a></div>
            </div>
        @endforeach
    </div>

    <div style="margin-top:14px">{{ $orders->links() }}</div>
</div>
@endsection
