@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="card card-lg fade-in">
    <h1 class="h1">Welcome back</h1>
    <p class="muted">Log in to continue your sweet journey.</p>

    <form method="POST" action="{{ route('login.post') }}" class="form">
        @csrf

        <label class="label">Email</label>
        <input class="input" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label class="label">Password</label>
        <input class="input" type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label class="check">
            <input type="checkbox" name="remember" value="1"> <span>Remember me</span>
        </label>

        <button class="btn btn-wide" type="submit">Login</button>

        <div class="muted" style="margin-top:10px">
            No account? <a class="link" href="{{ route('register') }}">Register</a>
        </div>
    </form>
</div>
@endsection
