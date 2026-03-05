@extends('layouts.app', ['title' => 'Edit Category'])

@section('content')
<div class="card card-lg fade-in">
    <h1 class="h1">Edit Category</h1>

    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="form">
        @csrf @method('PUT')

        <label class="label">Name</label>
        <input class="input" type="text" name="name" value="{{ old('name', $category->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label class="check"><input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}> <span>Active</span></label>

        <button class="btn" type="submit">Update</button>
        <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Cancel</a>
    </form>
</div>
@endsection
