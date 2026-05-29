<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- TOP NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success px-3">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Pharmacy System
        </a>

        <div class="ms-auto d-flex gap-3 align-items-center">

            <a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a>
            <a href="{{ route('products.index') }}" class="text-white text-decoration-none">Products</a>
            <a href="{{ route('cart.index') }}" class="text-white text-decoration-none">Cart</a>

            @auth
                <span class="text-white">{{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-light">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a>
            @endauth

        </div>
        <div class="mt-4 text-center">
            <p class="text-sm text-gray-600">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-green-600 font-bold">
                    Sign up here
                </a>
            </p>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container mt-4">
        @yield('content')
    </div>

</body>

</html>