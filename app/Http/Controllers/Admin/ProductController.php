<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function toggleStock($id)
    {
        $product = Product::findOrFail($id);

        $product->in_stock = !$product->in_stock;
        $product->save();

        return redirect()->back()->with('success', 'Stock status updated.');
    }
}