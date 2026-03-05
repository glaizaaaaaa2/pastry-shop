@extends('layouts.app', ['title' => 'Edit Product'])

@section('content')
<div class="card card-lg fade-in">
    <h1 class="h1">Edit Product</h1>

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="form">
        @csrf @method('PUT')

        <label class="label">Name</label>
        <input class="input" type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <label class="label">Category</label>
        <select class="input" name="category_id" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>

        <div class="grid grid-2">
            <div>
                <label class="label">Price</label>
                <input class="input" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
            </div>
            <div>
                <label class="label">Stock Qty</label>
                <input class="input" type="number" name="stock_qty" value="{{ old('stock_qty', $product->stock_qty) }}" required>
            </div>
        </div>

        <label class="label">Image URL (optional)</label>
        <input class="input" type="text" name="image_url" value="{{ old('image_url', $product->image_url) }}">

        <label class="label">Description (optional)</label>
        <textarea class="input" name="description" rows="3">{{ old('description', $product->description) }}</textarea>

        <label class="check"><input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}> <span>Active</span></label>

        <button class="btn" type="submit">Update</button>
        <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">Cancel</a>
    </form>
</div>
@endsection
