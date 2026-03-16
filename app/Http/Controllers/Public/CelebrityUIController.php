<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Celebrity;
use App\Models\Feedback;
use Inertia\Inertia;


class CelebrityUIController extends Controller
{
    // The Homepage: Shows all celebrities
    public function index()
    {
        $categories = Category::all();
        return Inertia::render('Public/Home', [
            'celebrities' => Celebrity::with('category')->latest()->get(),
             'categories' => $categories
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

    public function feedback() {
    return Inertia::render('Public/Feedback', [
        'categories' => Category::all()
    ]);
}

public function storeFeedback(Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);

    Feedback::create($data);

    session()->flash('message', 'Thank you for your feedback!');

    return back();
}
}
