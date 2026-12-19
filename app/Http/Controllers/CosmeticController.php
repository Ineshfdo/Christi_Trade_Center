<?php

namespace App\Http\Controllers;

use App\Models\Cosmetic;
use Illuminate\Http\Request;

class CosmeticController extends Controller
{
    public function index(Request $request)
    {
        $cosmetics = Cosmetic::query()
            ->filter($request->only(['s', 'origin', 'category', 'brand']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Cosmetic::categories();
        $subcategories = Cosmetic::brandsByCategory();
        $origins = Cosmetic::origins();

        return view('cosmetics.index', compact('cosmetics', 'categories', 'subcategories', 'origins'));
    }

    public function show(Cosmetic $cosmetic)
    {
        $relatedCosmetics = Cosmetic::query()
            ->where('category', $cosmetic->category)
            ->where('id', '!=', $cosmetic->id)
            ->latest()
            ->take(4)
            ->get();

        return view('cosmetics.show', compact('cosmetic', 'relatedCosmetics'));
    }
}
