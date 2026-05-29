<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $products = \App\Models\Product::all();
        $orders = \App\Models\Order::latest()->get();

        return view('admin.dashboard', compact('products', 'orders'));
    }
}