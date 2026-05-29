<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h1 class="mb-4 text-success">Shopping Cart</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(!empty($cart) && count($cart) > 0)

            <table class="table table-bordered bg-white shadow-sm">

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @php $total = 0; @endphp

                    @foreach($cart as $id => $item)

                        @php
                            $price = $item['price'] ?? 0;
                            $qty = $item['quantity'] ?? 0;
                            $subtotal = $price * $qty;
                            $total += $subtotal;
                        @endphp

                        <tr>

                            <td width="120">
                                <img src="{{ asset($item['image'] ?? 'images/no-image.png') }}" width="80">
                            </td>

                            <td>{{ $item['name'] ?? 'No name' }}</td>

                            <td>₱{{ number_format($price, 2) }}</td>

                            <td>{{ $qty }}</td>

                            <td>₱{{ number_format($subtotal, 2) }}</td>

                            <td>
                                <a href="{{ url('/cart/remove/' . $id) }}" class="btn btn-danger btn-sm">
                                    Delete
                                </a>
                            </td>

                        </tr>

                    @endforeach

                </tbody>
            </table>

            <div class="text-end">

                <h3 class="text-success">
                    Total: ₱{{ number_format($total, 2) }}
                </h3>

                <a href="{{ route('checkout') }}" class="btn btn-success mt-3">
                    Proceed to Checkout
                </a>

            </div>

        @else

            <div class="alert alert-warning">
                Cart is empty.
            </div>

        @endif

        <a href="/" class="btn btn-success mt-3">
            Continue Shopping
        </a>

    </div>

</body>

</html>