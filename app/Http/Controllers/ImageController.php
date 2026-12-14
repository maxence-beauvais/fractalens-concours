<?php

namespace App\Http\Controllers;

use App\Actions\Images\SubmitImage;
use App\Enums\Category;
use App\Http\Requests\StoreImageRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manages the fractal images submitted to the contest.
 *
 * Access control: the routes of this controller are reserved to the
 * authenticated users by the "auth" middleware (see routes/web.php).
 */
class ImageController extends Controller
{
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
