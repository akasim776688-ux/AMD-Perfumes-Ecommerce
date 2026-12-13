
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'AMD Perfumes | Fragrance')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
   
</head>
<body>

    <div class="announcement">
        {{ $announcement ?? 'MADE IN DUBAI · DISCOVER YOUR SIGNATURE SCENT' }}
    </div>

    <header class="site-header">

        <a class="brand" href="{{ route('home') }}">
            AMD <span>PERFUMES</span>
        </a>

        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('shop') }}">Shop</a>
            <a href="{{ route('home') }}#story">Our Story</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <div class="header-actions">

            <a href="{{ route('cart.index') }}">
                Cart ({{ array_sum(session('cart', [])) }})
            </a>

            @if(session()->has('user_id'))

                <a href="{{ route('account') }}">My Account</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-link">Sign Out</button>
                </form>

            @else

                <a href="{{ route('login') }}">Sign In</a>
                <a href="{{ route('register') }}">Register</a>

            @endif

        </div>

    </header>

    @if(session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="notice">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="notice">{{ $errors->first() }}</div>
    @endif

    @yield('content')

    <footer class="site-footer" id="footer">

        <div>
            <a class="brand footer-brand" href="{{ route('home') }}">
                AMD <span>PERFUMES</span>
            </a>
            <p>Fragrance made to leave an impression.</p>
        </div>

        <div class="footer-links">
            <a href="{{ route('shop') }}">Shop</a>
            <a href="{{ route('home') }}story">Our Story</a>
            <a href="{{ route('cart.index') }}">Shopping Cart</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>

        <small>
            © {{ date('Y') }} AMD Perfumes. All Rights Reserved.
        </small>

    </footer>

    <script src="{{ asset('assets/js/app.js') }}"></script>

</body>
</html>
