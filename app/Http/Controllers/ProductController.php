<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('in_stock', true)->latest()->get();

        return view('shop.index', compact('products'));
    }

    public function show(Product $product)
    {
        if (!$product->in_stock) {
            return redirect()->route('shop.index')
                ->with('error', 'Product is out of stock.');
        }

        return view('shop.show', compact('product'));
    }
}