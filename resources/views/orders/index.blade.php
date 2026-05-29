<!DOCTYPE html>
<html>

<head>
    <title>Sales History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h2 class="mb-4 text-success">Sales History</h2>

        <table class="table table-bordered bg-white">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Change</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                @foreach($orders as $order)

                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>₱{{ number_format($order->total, 2) }}</td>
                        <td>₱{{ number_format($order->payment, 2) }}</td>
                        <td>₱{{ number_format($order->change_amount, 2) }}</td>
                        <td>{{ $order->created_at }}</td>
                    </tr>

                @endforeach

            </tbody>

        </table>

        <a href="/" class="btn btn-success">Back Home</a>

    </div>

</body>

</html>