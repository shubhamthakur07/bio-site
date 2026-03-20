<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Celebrity;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CelebrityController extends Controller
{


    public function index()
    {
        return Inertia::render('Admin/Celebrities/Index', [
            'celebrities' => Celebrity::with('category')->latest()->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Celebrities/Add', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'profession' => 'required|string',
            'biography' => 'required|string',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string',
            'is_featured' => 'boolean',
            'profile_image' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $validated['slug'] = Str::slug($request->name);
        // Handle Image Upload
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('celebrities', 'public');
            $validated['profile_image'] = $path;
        }

        // Save the current user's ID as the writer
        $validated['user_id'] = auth()->id();

        Celebrity::create($validated);

        return redirect()->route('celebrities.index')->with('message', 'Celebrity Created!');
    }


    // Show the Edit Form
public function edit(Celebrity $celebrity)
{
    return Inertia::render('Admin/Celebrities/Edit', [
        'celebrity' => $celebrity,
        'categories' => Category::all()
    ]);
}

// Update the Data
public function update(Request $request, Celebrity $celebrity)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'profession' => 'required|string',
        'biography' => 'required|string',
        'birth_date' => 'nullable|date',
        'birth_place' => 'nullable|string',
        'is_featured' => 'boolean',
        'profile_image' => 'nullable|image|max:2048', // Validation stays
    ]);

    $validated['slug'] = \Illuminate\Support\Str::slug($request->name);

    // 1. Check if a NEW image was actually uploaded
    if ($request->hasFile('profile_image')) {
        // Delete the old file from the disk to save space
        if ($celebrity->profile_image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($celebrity->profile_image);
        }

        // Save the new file
        $path = $request->file('profile_image')->store('celebrities', 'public');
        $validated['profile_image'] = $path;
    } else {
        // 2. CRITICAL: If no new file, remove it from the array
        // so it doesn't overwrite the database with NULL
        unset($validated['profile_image']);
    }

    $celebrity->update($validated);

    return redirect()->route('celebrities.index')->with('message', 'Updated successfully!');
}

public function destroy(Celebrity $celebrity)
{
    // Delete the profile image if exists
    if ($celebrity->profile_image) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($celebrity->profile_image);
    }

    $celebrity->delete();

    return redirect()->route('celebrities.index')->with('message', 'Celebrity deleted successfully!');
}
}
