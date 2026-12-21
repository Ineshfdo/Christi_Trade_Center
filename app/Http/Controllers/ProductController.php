<?php

namespace App\Http\Controllers;

use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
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

        $hasSearch = trim((string) ($filters['s'] ?? '')) !== '';

        $matchingPerfumes = $hasSearch
            ? Perfume::query()->filter($filters)->latest()->get()
            : collect();

        $matchingToys = $hasSearch
            ? Toy::query()->filter($filters)->latest()->get()
            : collect();

        $matchingCosmetics = $hasSearch
            ? Cosmetic::query()->filter($filters)->latest()->get()
            : collect();

        $matchingCustomProducts = $hasSearch
            ? CustomProduct::query()
                ->with('section')
                ->whereHas('section', fn ($q) => $q->where('is_active', true))
                ->filter($filters)
                ->latest()
                ->get()
            : collect();

        $categories = Product::categories();
        $origins = Product::origins();

        return view('products.index', compact(
            'products',
            'matchingPerfumes',
            'matchingToys',
            'matchingCosmetics',
            'matchingCustomProducts',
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
