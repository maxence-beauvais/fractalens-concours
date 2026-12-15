<?php

namespace App\Http\Controllers;

use App\Actions\Images\SubmitImage;
use App\Enums\Category;
use App\Http\Requests\StoreImageRequest;
use App\Models\Image;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manages the fractal images submitted to the contest.
 *
 * Access control: the details page is open to everyone, the submission
 * of an image is reserved to the authenticated users by the "auth"
 * middleware (see routes/web.php).
 */
class ImageController extends Controller
{
    /**
     * Shows the details page of an image, with its reviews
     * from the most recent to the oldest.
     */
    public function show(Image $image): View
    {
        return view('images.show', [
            'image' => $image->load('author'),
            'reviews' => $image->reviews()->with('author')->latest()->get(),
        ]);
    }

    /**
     * Shows the form used to submit an image.
     */
    public function create(): View
    {
        return view('images.create', [
            'categories' => collect(Category::cases())
                ->mapWithKeys(fn (Category $category): array => [$category->value => $category->label()])
                ->all(),
        ]);
    }

    /**
     * Saves the submitted image, then goes back to the profile page
     * where the images of the user are listed.
     */
    public function store(StoreImageRequest $request, SubmitImage $submitImage): RedirectResponse
    {
        $submitImage->handle(
            $request->user(),
            $request->safe()->except(['thumbnail', 'large']),
            $request->file('thumbnail'),
            $request->file('large'),
        );

        return redirect()->route('profile.show')->with('status', 'image-submitted');
    }
}
