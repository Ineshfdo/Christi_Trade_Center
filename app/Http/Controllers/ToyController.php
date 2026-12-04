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
            ->latest()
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
