<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow p-4">

            <h2 class="text-black mb-4">Checkout</h2>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @php $total = 0; @endphp

            @foreach($cart as $item)
                @php
                    $total += $item['price'] * $item['quantity'];
                @endphp
            @endforeach

            <h4>Total Amount: ₱{{ $total }}</h4>

            <form method="POST" action="{{ route('checkout.process') }}">

                @csrf

                <div class="mb-3 mt-4">

                    <label class="form-label">Customer Name</label>

                    <input type="text" name="customer_name" class="form-control" required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Payment Amount</label>

                    <input type="number" name="payment" class="form-control" required>

                </div>

                <button class="btn btn-success">
                    Confirm Payment
                </button>

            </form>

        </div>

    </div>

</body>

</html>