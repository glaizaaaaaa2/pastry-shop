@extends('layouts.app', ['title' => 'Products'])

@section('content')
<div class="row-between fade-in">
    <div>
        <h1 class="h1">Products</h1>
        <div class="muted">Add, edit, and stock your treats.</div>
    </div>
    <a class="btn" href="{{ route('admin.products.create') }}">New Product</a>
</div>

<div class="card" style="margin-top:16px">
    <div class="table">
        <div class="trow thead"><div>ID</div><div>Name</div><div>Category</div><div>Price</div><div>Stock</div><div>Active</div><div></div></div>
        @foreach($products as $p)
            <div class="trow">
                <div class="t-title">{{ $p->id }}</div>
                <div>{{ $p->name }}</div>
                <div class="muted">{{ $p->category?->name }}</div>
                <div class="t-money">₱{{ number_format($p->price, 2) }}</div>
                <div>{{ $p->stock_qty }}</div>
                <div>{{ $p->is_active ? 'Yes' : 'No' }}</div>
                <div class="row" style="justify-content:flex-end">
                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.products.edit', $p->id) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-ghost btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div style="margin-top:14px">{{ $products->links() }}</div>
</div>
@endsection
