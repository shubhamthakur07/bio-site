<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Feedback;
use Inertia\Inertia;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // List all feedback messages
    public function index()
    {
        return Inertia::render('Admin/Feedback/Index', [
            'feedbacks' => Feedback::latest()->get()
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

    // Delete a feedback message
    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return back()->with('message', 'Feedback deleted.');
    }
}
