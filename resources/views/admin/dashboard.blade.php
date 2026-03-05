@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')
<div class="row-between fade-in">
    <div>
        <h1 class="h1">Admin Dashboard</h1>
        <div class="muted">Manage your pastries ✨</div>
    </div>
    <div class="row">
        <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Categories</a>
        <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">Products</a>
        <a class="btn" href="{{ route('admin.orders.index') }}">Orders</a>
    </div>
</div>

<div class="grid grid-4" style="margin-top:16px">
    <div class="card lift"><div class="muted">Products</div><div class="kpi">{{ $stats['products'] }}</div></div>
    <div class="card lift"><div class="muted">Categories</div><div class="kpi">{{ $stats['categories'] }}</div></div>
    <div class="card lift"><div class="muted">Orders</div><div class="kpi">{{ $stats['orders'] }}</div></div>
    <div class="card lift"><div class="muted">Pending</div><div class="kpi">{{ $stats['pending_orders'] }}</div></div>
</div>

<div class="card" style="margin-top:16px">
    <h2 class="h2">Recent Orders</h2>
    <div class="table">
        <div class="trow thead">
            <div>ID</div><div>Customer</div><div>Status</div><div>Total</div><div></div>
        </div>
        @foreach($recentOrders as $o)
            <div class="trow">
                <div class="t-title">{{ $o->id }}</div>
                <div>{{ $o->customer_name }}</div>
                <div><span class="pill">{{ $o->status }}</span></div>
                <div class="t-money">₱{{ number_format($o->grand_total, 2) }}</div>
                <div><a class="link" href="{{ route('admin.orders.show', $o->id) }}">View</a></div>
            </div>
        @endforeach
    </div>
</div>
@endsection
