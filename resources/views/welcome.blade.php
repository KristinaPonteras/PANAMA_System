<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lady of All Nations Pharmacy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: #f5f5f5;
        }

        .hero {
            background: #198754;
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .section-title {
            color: #198754;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* 5 CARDS PER ROW */
        .custom-five {
            width: 25%;
            padding: 16px;
        }

        @media (max-width: 1200px) {
            .custom-five {
                width: 25%;
            }
        }

        @media (max-width: 992px) {
            .custom-five {
                width: 33.33%;
            }
        }

        @media (max-width: 768px) {
            .custom-five {
                width: 50%;
            }
        }

        @media (max-width: 576px) {
            .custom-five {
                width: 100%;
            }
        }


        /* PRODUCT CARD */
        .product-card {
            border: none;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: 0.3s;

            /* MAKE IT SQUARE */
            min-height: auto;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }

        .product-img {
            height: 140px;
            width: 100%;
            object-fit: contain;
            padding: 10px;
            background: #fff;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1;
            padding: 12px;
            text-align: center;
        }

        .card-body h4 {
            font-size: 0.9rem;
            font-weight: 700;
            color: #222;
            min-height: auto;
        }

        .card-body p:first-of-type {
            font-size: 13px;
            color: #666;
            min-height: 10px;
        }

        .card-body h5 {
            font-size: 20px;
            font-weight: bold;
            margin-top: 5px;
        }


        .stock-text {
            font-size: 13px;

        }

        .btn-cart,
        .card-body .btn {

            border-radius: 10px;
            padding: 8px;
            font-size: 14px;
            border-radius: 8px;
        }

        .icon-circle,
        .profile-circle {
            width: 40px;
            height: 40px;
            transition: 0.2s;
            cursor: pointer;
        }

        .icon-circle:hover {
            background: #198754;
            color: white !important;
            border-color: #198754 !important;
        }

        .profile-circle:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand fw-bold text-success" href="/">
                Lady of All Nations Pharmacy
            </a>

            <!-- MENU -->
            <div class="d-flex flex-wrap align-items-center gap-4">

                <!-- NORMAL TEXT LINKS -->
                <a href="#home" class="text-decoration-none text-secondary">
                    Home
                </a>

                <a href="#about" class="text-decoration-none text-secondary">
                    About
                </a>

                <a href="#products" class="nav-link-custom text-decoration-none text-secondary">
                    Products
                </a>

                <a href="#contact" class="nav-link-custom text-decoration-none text-secondary">
                    Contact
                </a>

                <!-- BUTTONS -->
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-success me-2">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-success">
                        Sign Up
                    </a>
                @endguest

                @auth
                    @php
                        $cartCount = session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0;
                    @endphp

                    <div class="d-flex align-items-center gap-3">

                        <!-- CART ICON (OUTSIDE PROFILE) -->
                        <a href="{{ route('cart.index') }}" class="icon-circle rounded-circle border border-success text-success
                               d-flex justify-content-center align-items-center text-decoration-none position-relative">

                            <i class="bi bi-cart3"></i>

                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $cartCount }}
                                </span>
                            @endif

                        </a>

                        <!-- PROFILE DROPDOWN -->
                        <div class="dropdown">

                            <!-- PROFILE CIRCLE -->
                            <a href="#" class="profile-circle rounded-circle bg-success text-white
                                   d-flex justify-content-center align-items-center text-decoration-none fw-bold"
                                data-bs-toggle="dropdown">

                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                            </a>

                            <!-- DROPDOWN MENU -->
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                                <li class="px-3 py-2 text-muted small">
                                    Signed in as<br>
                                    <strong>{{ Auth::user()->name }}</strong>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i> Profile
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('cart.index') }}">
                                        <i class="bi bi-cart3 me-2"></i> My Cart
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>
                        </div>

                    </div>
                @endauth

            </div>

        </div>

    </nav>

    <!-- HERO SECTION -->
    <section id="home" class="hero">

        <div class="container">

            <h1 class="display-6 fw-bold">
                Lady of All Nations Pharmacy & General Merchandise
            </h1>

            <p class="lead mt-3">
                Your trusted community pharmacy for health and wellness.
            </p>

        </div>

    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-5 bg-white">

        <div class="container text-center">

            <h2 class="text-success fw-bold mb-4">
                About Us
            </h2>

            <p class="text-muted fs-5">
                Lady of All Nations Pharmacy is committed to providing
                affordable, safe, and high-quality medicines for the community.
            </p>

            <p class="text-muted fs-6 mt-3">
                We focus on patient care, accessibility, and trusted healthcare services.
            </p>

        </div>

    </section>
    <!-- PRODUCTS -->
    <section id="products" class="py-5">

        <div class="container">

            <h2 class="section-title text-center">
                Our Products
            </h2>

            <div class="row justify-content-center">

                @forelse($products as $product)

                    <div class="custom-five">

                        <div class="card product-card">

                            <img src="{{ $product->image }}" class="card-img-top product-img" alt="{{ $product->name }}">

                            <div class="card-body text-center">

                                <h4>{{ $product->name }}</h4>

                                <p>{{ $product->description }}</p>

                                <h5 class="text-success">
                                    ₱{{ $product->price }}
                                </h5>

                                <p>
                                    Stock: {{ $product->stock }}
                                </p>

                                @auth

                                    @if(Route::has('cart.add'))
                                        <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                            @csrf
                                            <div class="my-2 text-center">

                                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                                    class="form-control form-control-sm text-center"
                                                    style="width: 80px; margin:auto;">

                                            </div>

                                            <button class="btn btn-success w-100">
                                                Add to Cart
                                            </button>
                                        </form>
                                    @endif

                                @else

                                    <a href="{{ route('login') }}" class="btn btn-outline-success w-100">
                                        Add to Cart
                                    </a>

                                @endauth

                            </div>

                        </div>

                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        No products available yet.
                    </div>
                @endforelse

            </div>


        </div>

    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-5 bg-light">

        <div class="container">

            <h2 class="text-success fw-bold text-center mb-5">
                Contact Us
            </h2>

            <div class="row g-4">

                <!-- Contact Info -->
                <div class="col-md-6">

                    <div class="bg-white p-4 rounded shadow-sm h-100">

                        <h4 class="text-success mb-5">Visit Us</h4>

                        <p>📍 <strong>Address:</strong><br>
                            Lady of All Nations Pharmacy<br>
                            Poblacion, Cordova, Cordova, Cebu
                        </p>

                        <p>📞 <strong>Phone:</strong><br>
                            (032) 239-5016
                        </p>

                        <p>+ <strong>Plus Code:</strong><br>
                            7x34+33<br>
                            Cordova, Cebu
                        </p>

                    </div>

                </div>

                <!-- Contact Form -->
                <div class="col-md-6">

                    <div class="bg-white p-4 rounded shadow-sm h-100">

                        <h4 class="text-success mb-3">Our Location</h4>

                        <p class="text-muted">
                            Visit us at Lady of All Nations Pharmacy.
                        </p>

                        <!-- GOOGLE MAP -->
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1168.129721653869!2d123.94980453191558!3d10.252555330925391!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a99af57fcfa9ab%3A0x2ea53cc74660c85c!2sLady%20of%20All%20Nations%20Pharmacy%20%26%20General%20Merchandise!5e1!3m2!1sen!2sph!4v1778429715735!5m2!1sen!2sph"
                                style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>

                    </div>

                </div>

            </div>

    </section>

</body>

</html>