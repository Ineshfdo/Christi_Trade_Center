<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $filters = $request->only(['s', 'origin', 'category']);

        $products = Product::query()
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Product::categories();
        $origins = Product::origins();

        return view('products.index', compact(
            'products',
            'categories',
            'origins'
        ));
    }

    public function show(Product $product)
    {
        $relatedProducts = Product::query()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
