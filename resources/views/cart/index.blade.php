<x-app-layout>

    <div class="container py-5">

        <h1 style="color:red;">CART VIEW LOADED</h1>

        <h2 class="text-success mb-4">
            My Cart
        </h2>

        <table class="table table-bordered">

            <thead>

                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                </tr>

            </thead>

            <tbody>

                @forelse($cartItems as $item)

                    <tr>

                        <td>
                            {{ $item->product->name ?? 'Product Deleted' }}
                        </td>

                        <td>
                            ₱{{ $item->product->price ?? 0 }}
                        </td>

                        <td>
                            {{ $item->quantity }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center">
                            Cart is empty
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-app-layout>