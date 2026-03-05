<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Pastry Shop' }}</title>

    <!-- Pastry vibe fonts (Google Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="{{ asset('js/app.js') }}"></script>
</head>
<body class="bg-gradient">
    <div class="top-glow"></div>

    <header class="navbar">
        <div class="container nav-inner">
            <a class="brand" href="{{ route('shop.home') }}">
                <span class="brand-mark">🍰</span>
                <span class="brand-text">Sugar & Crumb</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('shop.menu') }}" class="nav-link">Menu</a>
                <a href="{{ route('cart.index') }}" class="nav-link">Cart</a>

                @auth
                    @if((auth()->user()->role ?? 'customer') === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button class="btn btn-ghost" type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Login</a>
                    <a href="{{ route('register') }}" class="btn">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container page">
        @if(session('toast'))
            <div class="toast" role="status">{{ session('toast') }}</div>
        @endif

        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <div>
                <div class="footer-title">Sugar & Crumb</div>
                <div class="footer-sub">Fresh bakes, soft vibes.</div>
            </div>
            <div class="footer-right">© {{ date('Y') }} Pastry Shop</div>
        </div>
    </footer>
</body>
</html>
