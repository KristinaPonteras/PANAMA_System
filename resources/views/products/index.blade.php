<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .page-title {
            font-weight: bold;
        }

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
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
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
            flex-grow: 1;
            padding: 12px;
        }

        .product-title {
            min-height: auto;
            font-size: 1rem;
            font-weight: 700;
            color: #222;
        }

        .product-description {
            min-height: auto;
            color: #666;
            font-size: 14px;
        }

        .product-price {
            font-size: 24px;
            font-weight: bold;
        }

        .stock-text {
            margin-bottom: 15px;
            color: #555;
            font-size: 14px;
        }

        .btn-cart {
            margin-top: auto;
            border-radius: 10px;
            padding: 10px;
            font-weight: 600;
        }

        /* RESPONSIVE FIXES */
        @media (max-width: 768px) {
            .product-card {
                max-width: 420px;
                margin: auto;
            }

            .product-img {
                height: 200px;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 1.5rem;
            }

            .product-description {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <div class="container py-5">


        <!-- TITLE -->
        <h2 class="text-success mb-5 text-center page-title">
            All Products
        </h2>

        <!-- PRODUCTS -->
        <div class="row g-4 align-items-stretch">

            @forelse($products as $product)

                <div class="col-12 col-sm-12 col-md-4 col-lg-3 d-flex justify-content-center">

                    <div class="card product-card h-100">

                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300' }}"
                            class="card-img-top product-img" alt="{{ $product->name }}">

                        <div class="card-body text-center">

                            <h4 class="product-title">
                                {{ $product->name }}
                            </h4>

                            <p class="product-description">
                                {{ $product->description }}
                            </p>

                            <h5 class="text-success product-price">
                                ₱{{ $product->price }}
                            </h5>

                            <p class="stock-text">
                                Stock: {{ $product->stock }}
                            </p>

                            @auth

                                @if(Route::has('cart.add'))

                                    <form method="POST" action="{{ url('/cart/add/' . $product->id) }}">

                                        @csrf

                                        <button class="btn btn-success btn-cart w-100">
                                            Add to Cart
                                        </button>

                                    </form>

                                @endif

                            @else

                                <a href="{{ route('login') }}" class="btn btn-outline-success btn-cart w-100">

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


    <!-- BACK BUTTON -->
    <div class="mt-5 mb-4 text-center">
        <a href="{{ url('/') }}" class="btn btn-success px-4 py-2">
            ← Back to Home
        </a>
    </div>

    </div>

</body>

</html>
</body>

</html>