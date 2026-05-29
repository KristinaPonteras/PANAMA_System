<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container py-5">


        <div class="mb-4">
            <a href="{{ url('/welcome') }}" class="bg-green-600 text-white px-4 py-2 rounded">
                ← Back to Home
            </a>
        </div>


        <h2 class="text-success mb-4">All Products</h2>



        <div class="row">

            @forelse($products as $product)

                <div class="col-md-4 mb-4">

                    <div class="card product-card h-50">

                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300' }}"
                            class="card-img-top product-img" alt="{{ $product->name }}">

                        <div class="card-body text-center">

                            <h4>{{ $product->name }}</h4>

                            <p>{{ $product->description }}</p>

                            <h5 class="text-success">
                                ₱{{ $product->price }}
                            </h5>

                            <p>Stock: {{ $product->stock }}</p>

                            @auth
                                @if(Route::has('cart.add'))
                                    <form method="POST" action="{{ url('/cart/add/' . $product->id) }}">
                                        @csrf
                                        <button class="btn btn-success w-100">
                                            Add to Cart 🛒
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-success w-100">
                                    Add to Cart
                                </a>
                            @endauth

                        </div>


                        <div class="mb-4">
                            <a href="{{ url('/') }}" class="bg-green-600 text-white px-4 py-2 rounded">
                                ← Back to Home
                            </a>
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

</body>

</html>