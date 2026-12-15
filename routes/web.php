<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\ReviewController;
use App\Models\Review;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');


// The catalogue, the ranking and the details pages are open to everyone, like the home page.
Route::get('/images', [ImageController::class, 'index'])->name('images.index');
Route::get('/classement', RankingController::class)->name('ranking');


Route::get('/images/{image}', [ImageController::class, 'show'])
    ->whereNumber('image')
    ->name('images.show');

// Pages reserved to authenticated users: a guest is redirected to the login page.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Only the user themself or an administrator can edit a profile (UserPolicy::update).
    Route::get('/users/{user}/edit', [ProfileController::class, 'edit'])
        ->can('update', 'user')
        ->name('users.edit');
    Route::put('/users/{user}', [ProfileController::class, 'update'])
        ->can('update', 'user')
        ->name('users.update');

    // Submission of a fractal image.
    Route::get('/images/create', [ImageController::class, 'create'])->name('images.create');
    Route::post('/images', [ImageController::class, 'store'])->name('images.store');

    // Reviews: nobody reviews their own image or reviews an image twice (ReviewPolicy::create),
    // and only the author of a review or an administrator can change it (ReviewPolicy::update/delete).
    Route::post('/images/{image}/reviews', [ReviewController::class, 'store'])
        ->can('create', [Review::class, 'image'])
        ->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])
        ->can('update', 'review')
        ->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])
        ->can('update', 'review')
        ->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->can('delete', 'review')
        ->name('reviews.destroy');
});
