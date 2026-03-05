@extends('layouts.app', ['title' => 'Categories'])

@section('content')
<div class="row-between fade-in">
    <div>
        <h1 class="h1">Categories</h1>
        <div class="muted">Organize your menu.</div>
    </div>
    <a class="btn" href="{{ route('admin.categories.create') }}">New Category</a>
</div>

<div class="card" style="margin-top:16px">
    <div class="table">
        <div class="trow thead"><div>ID</div><div>Name</div><div>Active</div><div></div></div>
        @foreach($categories as $c)
            <div class="trow">
                <div class="t-title">{{ $c->id }}</div>
                <div>{{ $c->name }}</div>
                <div>{{ $c->is_active ? 'Yes' : 'No' }}</div>
                <div class="row" style="justify-content:flex-end">
                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.edit', $c->id) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-ghost btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div style="margin-top:14px">{{ $categories->links() }}</div>
</div>
@endsection
