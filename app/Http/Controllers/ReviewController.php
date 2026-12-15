<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Image;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manages the reviews given on the images.
 *
 * Access control: the routes of this controller are reserved to the
 * authenticated users by the "auth" middleware, and each action is
 * authorized by the ReviewPolicy (see routes/web.php).
 */
class ReviewController extends Controller
{
    /**
     * Saves the review given by the authenticated user on the image.
     */
    public function store(ReviewRequest $request, Image $image): RedirectResponse
    {
        $review = new Review($request->validated());
        $review->author()->associate($request->user());
        $image->reviews()->save($review);

        return $this->backToImage($image, 'review-created');
    }

    /**
     * Shows the form used to update a review.
     */
    public function edit(Review $review): View
    {
        return view('reviews.edit', ['review' => $review->load(['author', 'image'])]);
    }

    /**
     * Updates the review.
     */
    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        $review->update($request->validated());

        return $this->backToImage($review->image, 'review-updated');
    }

    /**
     * Deletes the review.
     */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return $this->backToImage($review->image, 'review-deleted');
    }

    /**
     * Goes back to the reviews of the details page of the image,
     * with the given status message.
     */
    private function backToImage(Image $image, string $status): RedirectResponse
    {
        return redirect()->to(route('images.show', $image).'#avis')->with('status', $status);
    }
}
