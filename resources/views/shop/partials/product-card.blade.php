<div class="card product-card lift">
    <a href="{{ route('shop.product', $p->id) }}" class="product-img" style="background-image:url('{{ $p->image_url ?: 'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?auto=format&fit=crop&w=800&q=80' }}')"></a>
    <div class="product-body">
        <div class="product-title">{{ $p->name }}</div>
        <div class="product-meta">
            <span class="pill">₱{{ number_format($p->price, 2) }}</span>
            <span class="muted">Stock: {{ $p->stock_qty }}</span>
        </div>
        <form method="POST" action="{{ route('cart.add', $p->id) }}" class="row">
            @csrf
            <input class="input input-sm" type="number" name="qty" value="1" min="1" max="99" />
            <button class="btn btn-sm" type="submit">Add</button>
        </form>
    </div>
</div>
