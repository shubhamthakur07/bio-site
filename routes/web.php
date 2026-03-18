<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CelebrityController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Public\CelebrityUIController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Public\NewsletterController;

/*
|--------------------------------------------------------------------------
| Public Routes (No Login Required)
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', [CelebrityUIController::class, 'index'])->name('public.home');

// Biography Detail Page
Route::get('/biography/{slug}', [CelebrityUIController::class, 'show'])->name('public.show');

// Category Filter Page
Route::get('/category/{slug}', [CelebrityUIController::class, 'category'])->name('public.category');

// About Page
Route::get('/about', [CelebrityUIController::class, 'about'])->name('public.about');

// Feedback Form (Viewing and Submitting)
Route::get('/feedback', [FeedbackController::class, 'feedback'])->name('public.feedback');
Route::post('/feedback', [FeedbackController::class, 'storeFeedback'])->name('feedback.store');
Route::get('/category/{slug}', [CelebrityUIController::class, 'category'])->name('public.category');
Route::get('/api/search-suggestions', [CelebrityUIController::class, 'searchSuggestions']);

Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Admin Routes (Login Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Celebrity Management (CRUD)
    Route::get('/admin/celebrities', [CelebrityController::class, 'index'])->name('celebrities.index');
    Route::get('/admin/celebrities/create', [CelebrityController::class, 'create'])->name('celebrities.create');
    Route::post('/admin/celebrities', [CelebrityController::class, 'store'])->name('celebrities.store');
    Route::get('/admin/celebrities/{celebrity}/edit', [CelebrityController::class, 'edit'])->name('celebrities.edit');
    Route::post('/admin/celebrities/{celebrity}', [CelebrityController::class, 'update'])->name('celebrities.update');
    Route::delete('/admin/celebrities/{celebrity}', [CelebrityController::class, 'destroy'])->name('celebrities.destroy');

    // Category Management
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/admin/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');


    // Feedback Management (Admin Inbox)
    Route::get('/admin/feedback', [FeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::delete('/admin/feedback/{feedback}', [FeedbackController::class, 'destroy'])->name('admin.feedback.destroy');
    // Subscriber Admin
Route::get('/admin/subscribers', [SubscriberController::class, 'index'])->name('admin.subscribers.index');
Route::delete('/admin/subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('admin.subscribers.destroy');
Route::get('/admin/send-newsletter', [SubscriberController::class, 'createEmail'])->name('admin.subscribers.send');
Route::post('/admin/send-newsletter', [SubscriberController::class, 'sendEmail'])->name('admin.subscribers.send.process');
});

require __DIR__.'/auth.php';
