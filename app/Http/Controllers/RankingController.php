<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Displays the ranking of the best rated images.
 *
 * Access control: the ranking is open to everyone (see routes/web.php).
 */
class RankingController extends Controller
{
    /** Number of images displayed in the ranking. */
    private const int RANKING_SIZE = 20;

    /**
     * Shows the best rated images, from the highest average rating to the
     * lowest, optionally filtered by category (?category=julia). Only the
     * images which received at least one review are ranked; between two
     * images with the same average, the one with more reviews comes first.
     */
    public function __invoke(Request $request): View
    {
        $category = $request->enum('category', Category::class);

        return view('ranking', [
            'category' => $category,
            'images' => Image::query()
                ->with('author')
                ->has('reviews')
                ->inCategory($category)
                ->orderByDesc('average_rating')
                ->orderByDesc('reviews_count')
                ->oldest()
                ->limit(self::RANKING_SIZE)
                ->get(),
        ]);
    }
}
