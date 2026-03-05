@extends('layouts.app', ['title' => 'Menu'])

@section('content')
<div class="row-between fade-in">
    <div>
        <h1 class="h1">Menu</h1>
        <div class="muted">Choose your cravings ✨</div>
    </div>
    <div class="chips">
        <a class="chip {{ !$categoryId ? 'chip-active' : '' }}" href="{{ route('shop.menu') }}">All</a>
        @foreach($categories as $c)
            <a class="chip {{ $categoryId === $c->id ? 'chip-active' : '' }}" href="{{ route('shop.menu', ['category' => $c->id]) }}">{{ $c->name }}</a>
        @endforeach
    </div>
</div>

<div class="grid grid-3" style="margin-top:18px">
    @foreach($products as $p)
        @include('shop.partials.product-card', ['p' => $p])
    @endforeach
</div>

<div style="margin-top:18px">{{ $products->links() }}</div>
@endsection
