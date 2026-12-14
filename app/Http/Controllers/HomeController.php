<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Displays the home page, which presents the contest.
 */
class HomeController extends Controller
{
    /** Number of random images displayed on the home page. */
    private const int RANDOM_IMAGES_COUNT = 6;

    /**
     * Shows the contest presentation, a random selection of images and,
     * for an authenticated user, the images they submitted.
     */
    public function __invoke(Request $request): View
    {
        return view('welcome', [
            'randomImages' => Image::query()->randomSelection(self::RANDOM_IMAGES_COUNT)->get(),
            'myImages' => $request->user()?->images()->with('author')->latest()->get(),
        ]);
    }
}
