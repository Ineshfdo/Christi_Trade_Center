<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use Illuminate\Http\Request;

class PerfumeController extends Controller
{
    public function index(Request $request)
    {
        $perfumes = Perfume::query()
            ->filter($request->only(['s', 'origin', 'category', 'collection']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $collections = Perfume::collections();
        $categories = Perfume::categories($request->input('collection'));
        $origins = Perfume::origins();

        return view('perfumes.index', compact('perfumes', 'collections', 'categories', 'origins'));
    }

    public function show(Perfume $perfume)
    {
        $relatedPerfumes = Perfume::query()
            ->where('category', $perfume->category)
            ->where('id', '!=', $perfume->id)
            ->latest()
            ->take(4)
            ->get();

        return view('perfumes.show', compact('perfume', 'relatedPerfumes'));
    }
}
