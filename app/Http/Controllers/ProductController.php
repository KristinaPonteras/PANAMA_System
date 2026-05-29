<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // SHOW CREATE FORM
    public function create()
    {
        return view('products.create');
    }

    // STORE PRODUCT
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'stock' => 'required',
            'image' => 'required|image'
        ]);

        $image = $request->file('image')->store('products', 'public');

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $image
        ]);

        return redirect('/admin/dashboard')
            ->with('success', 'Product added successfully!');
    }

    // SHOW EDIT FORM
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    // UPDATE PRODUCT
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ];

        if ($request->hasFile('image')) {

            $image = $request->file('image')
                ->store('products', 'public');

            $data['image'] = $image;
        }

        $product->update($data);

        return redirect('/admin/dashboard')
            ->with('success', 'Product updated successfully!');
    }

    // DELETE PRODUCT
    public function delete($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect('/admin/dashboard')
            ->with('success', 'Product deleted successfully!');
    }

    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }
}