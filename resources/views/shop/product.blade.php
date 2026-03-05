@extends('layouts.app', ['title' => $product->name])

@section('content')
<div class="grid grid-2 fade-in">
    <div class="card" style="padding:0; overflow:hidden">
        <div class="product-hero" style="background-image:url('{{ $product->image_url ?: 'https://images.unsplash.com/photo-1542826438-8b2c1b7a38b3?auto=format&fit=crop&w=1200&q=80' }}')"></div>
    </div>

    <div class="card">
        <h1 class="h1" style="margin-bottom:6px">{{ $product->name }}</h1>
        <div class="muted" style="margin-bottom:12px">A sweet little treat.</div>

        <div class="price">₱{{ number_format($product->price, 2) }}</div>
        <div class="muted" style="margin-top:4px">Stock: {{ $product->stock_qty }}</div>

        <p style="margin-top:14px">{{ $product->description ?: 'Baked with love and a tiny sprinkle of magic.' }}</p>

        <form method="POST" action="{{ route('cart.add', $product->id) }}" class="row" style="margin-top:14px">
            @csrf
            <input class="input" type="number" name="qty" value="1" min="1" max="99">
            <button class="btn" type="submit">Add to Cart</button>
            <a class="btn btn-ghost" href="{{ route('cart.index') }}">Go to Cart</a>
        </form>
    </div>
</div>
@endsection
