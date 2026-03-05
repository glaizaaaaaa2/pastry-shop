@extends('layouts.app', ['title' => 'New Category'])

@section('content')
<div class="card card-lg fade-in">
    <h1 class="h1">New Category</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="form">
        @csrf
        <label class="label">Name</label>
        <input class="input" type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label class="check"><input type="checkbox" name="is_active" value="1" checked> <span>Active</span></label>

        <button class="btn" type="submit">Save</button>
        <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Cancel</a>
    </form>
</div>
@endsection
