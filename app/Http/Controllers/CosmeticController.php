<?php

namespace App\Http\Controllers;

use App\Models\Cosmetic;
use Illuminate\Http\Request;

class CosmeticController extends Controller
{
    public function index(Request $request)
    {
        $cosmetics = Cosmetic::query()
            ->filter($request->only(['s', 'origin', 'category']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Cosmetic::categories();
        $origins = Cosmetic::origins();

        return view('cosmetics.index', compact('cosmetics', 'categories', 'origins'));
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
