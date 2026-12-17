<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use Illuminate\Http\Request;

class PerfumeController extends Controller
{
    public function index(Request $request)
    {
        $activeCollection = $request->input('collection', 'Original Perfumes');

        $filters = $request->only(['s', 'origin', 'category']);
        $filters['collection'] = $activeCollection;

        $perfumes = Perfume::query()
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $collections = Perfume::collections();
        $categories = Perfume::categories($activeCollection);
        $origins = Perfume::origins();

        return view('perfumes.index', compact('perfumes', 'collections', 'activeCollection', 'categories', 'origins'));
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
