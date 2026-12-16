<?php

namespace App\Http\Controllers;

use App\Models\Toy;
use Illuminate\Http\Request;

class ToyController extends Controller
{
    public function index(Request $request)
    {
        $toys = Toy::query()
            ->filter($request->only(['s', 'origin', 'category']))
            ->orderByRaw("CASE WHEN category = 'Dolls & Plush' THEN 0 ELSE 1 END")
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Toy::categories();
        $origins = Toy::origins();

        return view('toys.index', compact('toys', 'categories', 'origins'));
    }

    public function show(Toy $toy)
    {
        $relatedToys = Toy::query()
            ->where('category', $toy->category)
            ->where('id', '!=', $toy->id)
            ->latest()
            ->take(4)
            ->get();

        return view('toys.show', compact('toy', 'relatedToys'));
    }
}
