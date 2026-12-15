<?php

namespace App\Http\Controllers;

use App\Actions\Images\SubmitImage;
use App\Enums\Category;
use App\Http\Requests\StoreImageRequest;
use App\Models\Image;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

/**
 * Manages the fractal images submitted to the contest.
 *
 * Access control: the details page is open to everyone, the submission
 * of an image is reserved to the authenticated users by the "auth"
 * middleware (see routes/web.php).
 */
class ImageController extends Controller
{

    /** Number of images displayed on each page of the catalogue. */
    private const int CATALOGUE_PAGE_SIZE = 12;

    /**
     * Shows the catalogue of all the submitted images, from the most recent
     * to the oldest, optionally filtered by category (?category=julia).
     * An unknown category is ignored.
     */
    public function index(Request $request): View
    {
        $category = $request->enum('category', Category::class);

        return view('images.index', [
            'category' => $category,
            'images' => Image::query()
                ->with('author')
                ->inCategory($category)
                ->latest()
                ->paginate(self::CATALOGUE_PAGE_SIZE)
                ->withQueryString(),
        ]);
    }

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
