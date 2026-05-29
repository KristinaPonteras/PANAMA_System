<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h1 class="text-success mb-5">
            Admin Dashboard
        </h1>

        <a href="{{ route('products.create') }}" class="btn btn-success mb-4">
            Add Product
        </a>

        <div class="card p-4 shadow mb-5">

            <h3 class="mb-4">Products</h3>

            <table class="table table-bordered">

                <thead class="table-success">
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($products as $product)

                        <tr>

                            <td>{{ $product->name }}</td>

                            <td>₱{{ $product->price }}</td>

                            <td>{{ $product->stock }}</td>

                            <td>

                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="{{ route('products.delete', $product->id) }}" class="btn btn-danger btn-sm">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="card p-4 shadow">

            <h3 class="mb-4">Orders</h3>

            <table class="table table-bordered">

                <thead class="table-success">
                    <tr>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Change</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        <tr>
                            <td>
                                <a href="/admin/orders/{{ $order->id }}">
                                    {{ $order->customer_name }}
                                </a>
                            </td>
                            <td>₱{{ number_format($order->total, 2) }}</td>
                            <td>₱{{ number_format($order->payment, 2) }}</td>
                            <td>₱{{ number_format($order->change_amount, 2) }}</td>
                            <td>{{ $order->created_at }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No orders yet</td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>