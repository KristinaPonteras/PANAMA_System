<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // SHOW CART
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart', compact('cart'));
    }

    // ADD TO CART
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $quantity = $request->quantity ?? 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            $cart[$id]['quantity'] += $quantity;

        } else {

            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "image" => $product->image,
                "quantity" => $quantity
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart!');
    }

    // REMOVE ITEM
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            unset($cart[$id]);

            session()->put('cart', $cart);
        }

        return back()->with('success', 'Product removed!');
    }

    // SHOW CHECKOUT PAGE
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {

            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        return view('checkout', compact('cart'));
    }

    // PROCESS CHECKOUT
    public function processCheckout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'payment' => 'required|numeric'
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {

            return back()->with('error', 'Cart is empty.');
        }

        // COMPUTE TOTAL
        $total = 0;

        foreach ($cart as $item) {

            $total += $item['price'] * $item['quantity'];
        }

        // CHECK PAYMENT
        if ($request->payment < $total) {

            return back()->with('error', 'Insufficient payment.');
        }

        $change = $request->payment - $total;

        DB::beginTransaction();

        try {

            // CREATE ORDER
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'total' => $total,
                'payment' => $request->payment,
                'change_amount' => $change
            ]);

            // SAVE ORDER ITEMS
            foreach ($cart as $id => $item) {

                $product = Product::find($id);

                if (!$product) {

                    throw new \Exception("Product not found.");
                }

                // CHECK STOCK
                if ($product->stock < $item['quantity']) {

                    throw new \Exception("Not enough stock for {$product->name}");
                }

                // CREATE ORDER ITEM
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // UPDATE STOCK
                $product->stock -= $item['quantity'];

                $product->save();
            }

            DB::commit();

            // CLEAR CART
            session()->forget('cart');

            // SHOW RECEIPT
            return view('receipt', [
                'customer_name' => $request->customer_name,
                'cart' => $cart,
                'total' => $total,
                'payment' => $request->payment,
                'change' => $change
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}

