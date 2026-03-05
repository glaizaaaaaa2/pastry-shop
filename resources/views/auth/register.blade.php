@extends('layouts.app', ['title' => 'Register'])

@section('content')
<div class="card card-lg fade-in">
    <h1 class="h1">Create an account</h1>
    <p class="muted">Save your orders and checkout faster.</p>

    <form method="POST" action="{{ route('register.post') }}" class="form">
        @csrf

        <label class="label">Name</label>
        <input class="input" type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label class="label">Email</label>
        <input class="input" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label class="label">Password</label>
        <input class="input" type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label class="label">Confirm Password</label>
        <input class="input" type="password" name="password_confirmation" required>

        <button class="btn btn-wide" type="submit">Register</button>

        <div class="muted" style="margin-top:10px">
            Already have an account? <a class="link" href="{{ route('login') }}">Login</a>
        </div>
    </form>
</div>
@endsection
