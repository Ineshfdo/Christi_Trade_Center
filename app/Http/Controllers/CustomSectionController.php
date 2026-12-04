<?php

namespace App\Http\Controllers;

use App\Models\CustomProduct;
use App\Models\CustomSection;
use Illuminate\Http\Request;

class CustomSectionController extends Controller
{
    public function index(Request $request, CustomSection $section)
    {
        abort_unless($section->is_active, 404);

        $products = $section->products()
            ->filter($request->only(['s', 'origin', 'category']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = CustomProduct::categoriesForSection($section->id);
        $origins = CustomProduct::originsForSection($section->id);

        return view('custom-sections.index', compact('section', 'products', 'categories', 'origins'));
    }

    public function show(CustomSection $section, CustomProduct $customProduct)
    {
        abort_unless($section->is_active && $customProduct->custom_section_id === $section->id, 404);

        $relatedItems = $section->products()
            ->where('category', $customProduct->category)
            ->where('id', '!=', $customProduct->id)
            ->latest()
            ->take(4)
            ->get();

        return view('custom-sections.show', compact('section', 'customProduct', 'relatedItems'));
    }
}
