<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow p-4">

            <h2 class="text-success mb-4">
                Edit Product
            </h2>

            <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label>Name</label>

                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                </div>

                <div class="mb-3">
                    <label>Description</label>

                    <textarea name="description" class="form-control">{{ $product->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Price</label>

                    <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
                </div>

                <div class="mb-3">
                    <label>Stock</label>

                    <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
                </div>

                <div class="mb-3">
                    <label>New Image</label>

                    <input type="file" name="image" class="form-control">
                </div>

                <button class="btn btn-success">
                    Update Product
                </button>

            </form>

        </div>

    </div>

</body>

</html>