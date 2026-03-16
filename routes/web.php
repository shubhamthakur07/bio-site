<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CelebrityController;
use App\Http\Controllers\Public\CelebrityUIController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/celebrity/create', [CelebrityController::class, 'create'])->name('celebrities.create');
    Route::post('/admin/celebrity', [CelebrityController::class, 'store'])->name('celebrities.store');


   Route::get('/admin/celebrities', [CelebrityController::class, 'index'])->name('celebrities.index');

    // Create & Store
    Route::get('/admin/celebrity/create', [CelebrityController::class, 'create'])->name('celebrities.create');
    Route::post('/admin/celebrity', [CelebrityController::class, 'store'])->name('celebrities.store');

    // Edit & Update
    Route::get('/admin/celebrity/{celebrity}/edit', [CelebrityController::class, 'edit'])->name('celebrities.edit');
    Route::post('/admin/celebrity/{celebrity}', [CelebrityController::class, 'update'])->name('celebrities.update');

    // Delete
    Route::delete('/admin/celebrity/{celebrity}', [CelebrityController::class, 'destroy'])->name('celebrities.destroy');
    Route::get('/', [CelebrityUIController::class, 'index'])->name('public.home');
    Route::get('/biography/{slug}', [CelebrityUIController::class, 'show'])->name('public.show');
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/admin/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/about', [CelebrityUIController::class, 'about'])->name('public.about');
Route::get('/feedback', [CelebrityUIController::class, 'feedback'])->name('public.feedback');
Route::post('/feedback', [CelebrityUIController::class, 'storeFeedback']);
});

require __DIR__.'/auth.php';
