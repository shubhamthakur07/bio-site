<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterMail; // We will create this next
use Inertia\Inertia;

class SubscriberController extends Controller
{
    // List all subscribers
    public function index()
    {
        return Inertia::render('Admin/Subscribers/Index', [
            'subscribers' => Subscriber::latest()->get()
        ]);
    }

    // Show the form to write the email
    public function createEmail()
    {
        return Inertia::render('Admin/Subscribers/SendEmail');
    }

    // Process sending the email
    public function sendEmail(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $subscribers = Subscriber::all();

        foreach ($subscribers as $subscriber) {
            // We send an email to each subscriber
            Mail::to($subscriber->email)->send(new NewsletterMail($request->subject, $request->content));
        }

        return redirect()->route('admin.subscribers.index')->with('message', 'Newsletter sent to all subscribers!');
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();
        return back()->with('message', 'Subscriber removed.');
    }
}
