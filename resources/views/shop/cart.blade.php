@extends('layouts.app', ['title' => 'Cart'])

@section('content')
<div class="row-between fade-in">
    <div>
        <h1 class="h1">Your Cart</h1>
        <div class="muted">Ready for checkout?</div>
    </div>

    <form method="POST" action="{{ route('cart.clear') }}">
        @csrf
        <button class="btn btn-ghost" type="submit">Clear</button>
    </form>
</div>

@if(!$items)
    <div class="card" style="margin-top:16px">
        <p>Your cart is empty. 🍪</p>
        <a class="btn" href="{{ route('shop.menu') }}">Browse Menu</a>
    </div>
@else
    <form method="POST" action="{{ route('cart.update') }}" class="card" style="margin-top:16px">
        @csrf

        <div class="table">
            <div class="trow thead">
                <div>Item</div>
                <div>Qty</div>
                <div>Total</div>
                <div></div>
            </div>

            @foreach($items as $it)
                <div class="trow">
                    <div>
                        <div class="t-title">{{ $it['product']->name }}</div>
                        <div class="muted">₱{{ number_format($it['product']->price, 2) }} each</div>
                    </div>
                    <div>
                        <input class="input input-sm" type="number" name="qty[{{ $it['product']->id }}]" value="{{ $it['qty'] }}" min="0" max="99">
                    </div>
                    <div class="t-money">₱{{ number_format($it['line_total'], 2) }}</div>
                    <div>
                        <form method="POST" action="{{ route('cart.remove', $it['product']->id) }}">
                            @csrf
                            <button class="btn btn-ghost btn-sm" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row-between" style="margin-top:14px">
            <div>
                <div class="muted">Subtotal</div>
                <div class="price">₱{{ number_format($totals['grand_total'], 2) }}</div>
            </div>
            <div class="row">
                <button class="btn btn-ghost" type="submit">Update Cart</button>
                @auth
                    <a class="btn" href="{{ route('checkout.show') }}">Checkout</a>
                @else
                    <a class="btn" href="{{ route('login') }}">Login to Checkout</a>
                @endauth
            </div>
        </div>
    </form>
@endif
@endsection
