<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// The details page of an image is open to everyone, like the home page.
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
});
