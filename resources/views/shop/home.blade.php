@extends('layouts.app', ['title' => 'Sugar & Crumb'])

@section('content')
<section class="hero fade-in">
    <div class="hero-left">
        <h1 class="hero-title">Soft bakes, sweet moments.</h1>
        <p class="hero-sub">A cozy pastry shop demo built with Laravel — pink & latte vibes included.</p>
        <div class="hero-actions">
            <a class="btn" href="{{ route('shop.menu') }}">Browse Menu</a>
            <a class="btn btn-ghost" href="{{ route('cart.index') }}">View Cart</a>
        </div>
        <div class="chips">
            @foreach($categories as $c)
                <a class="chip" href="{{ route('shop.menu', ['category' => $c->id]) }}">{{ $c->name }}</a>
            @endforeach
        </div>
    </div>

    <div class="hero-right">
        <div class="hero-card floaty">
            <div class="hero-badge">Today’s Picks</div>
            <div class="grid grid-2">
                @foreach($featured as $p)
                    <a class="product-mini" href="{{ route('shop.product', $p->id) }}">
                        <div class="thumb" style="background-image:url('{{ $p->image_url ?: 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=600&q=80' }}')"></div>
                        <div>
                            <div class="mini-title">{{ $p->name }}</div>
                            <div class="mini-price">₱{{ number_format($p->price, 2) }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section">
    <h2 class="h2">Fresh from the oven</h2>
    <div class="grid grid-3">
        @foreach($featured as $p)
            @include('shop.partials.product-card', ['p' => $p])
        @endforeach
    </div>
</section>
@endsection
