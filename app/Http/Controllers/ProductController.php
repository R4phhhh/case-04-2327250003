<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 'active')
            ->latest()
            ->get();

        return view('user.products', compact('products'));
    }
}