<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Celebrity;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Inertia\Inertia;


class CelebrityUIController extends Controller
{
    // The Homepage: Shows all celebrities
 public function index(Request $request)
{
    $query = Celebrity::query();

    // Handling Search
    if ($request->has('search')) {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'LIKE', "%{$searchTerm}%")
              ->orWhere('profession', 'LIKE', "%{$searchTerm}%");
        });
    }

    return Inertia::render('Public/Home', [
        'celebrities' => $query->with(['category', 'user'])
                                ->orderBy('is_featured', 'desc')
                                ->latest()
                                ->paginate(9)
                                ->withQueryString(),

        'categories' => Category::all(),
        'filters' => $request->only(['search'])
    ]);
}

    // The Detail Page: Shows one celebrity's full story
    public function show($slug)
{
    $celebrity = Celebrity::where('slug', $slug)->with('category')->firstOrFail();
    $categories = Category::all(); // Get all categories for the menu

    return Inertia::render('Public/Show', [
        'celebrity' => $celebrity,
        'categories' => $categories
    ]);
}



public function about()
{
    return Inertia::render('Public/About', [
        'categories' => Category::all()
    ]);
}

public function category($slug)
    {
        // 1. Find the category by slug
        $category = Category::where('slug', $slug)->firstOrFail();

        // 2. Get celebrities in this category (with their category and writer info)
        $celebrities = Celebrity::where('category_id', $category->id)
            ->with(['category', 'user'])
            ->latest()
            ->get();

        // 3. Return a specific Category view
        return Inertia::render('Public/Category', [
            'category' => $category,
            'celebrities' => $celebrities,
            'categories' => Category::all() // Required for the Navbar dropdown
        ]);
    }

    public function searchSuggestions(Request $request)
{
    $query = $request->get('query');

    // Fetch only name, slug, and profession to keep the data light
    $suggestions = \App\Models\Celebrity::where('name', 'LIKE', "%{$query}%")
        ->select('id', 'name', 'slug', 'profession')
        ->limit(5)
        ->get();

    return response()->json($suggestions);
}
}
