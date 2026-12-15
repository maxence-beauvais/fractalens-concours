<?php

namespace App\Models;

use App\Enums\Category;
use Database\Factories\ImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * A fractal image submitted to the contest.
 *
 * The files of the image are stored on the "public" disk, in the
 * "images/thumbnail" and "images/large" directories: the database
 * only contains their paths.
 *
 * The average rating and the number of reviews are not stored: they are
 * computed from the reviews each time images are retrieved ("rating"
 * global scope), so that they are always up to date.
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string $command_line
 * @property int $width
 * @property int $height
 * @property Category $category
 * @property string $thumbnail_path
 * @property string $large_path
 * @property-read float|null $average_rating average of the ratings of the reviews, null without review
 * @property-read int $reviews_count number of reviews
 * @property int $user_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
#[Fillable([
    'title',
    'description',
    'command_line',
    'width',
    'height',
    'category',
    'thumbnail_path',
    'large_path',
])]
class Image extends Model
{
    /** @use HasFactory<ImageFactory> */
    use HasFactory;

    /** Directory of the public disk where the thumbnails are stored. */
    public const string THUMBNAIL_DIRECTORY = 'images/thumbnail';

    /** Directory of the public disk where the large images are stored. */
    public const string LARGE_DIRECTORY = 'images/large';

    /**
     * Adds to every query on the images their average rating and their
     * number of reviews, computed by the database from the reviews
     * (AVG and COUNT subqueries).
     */
    protected static function booted(): void
    {
        static::addGlobalScope('rating', function (Builder $query): void {
            $query->withAvg('reviews as average_rating', 'rating')->withCount('reviews');
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => Category::class,
            'width' => 'integer',
            'height' => 'integer',
            'average_rating' => 'float',
        ];
    }

    /**
     * The user who submitted the image.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The reviews given on the image.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Tells whether the given user has already given a review on the image.
     */
    public function isReviewedBy(User $user): bool
    {
        return $this->reviews()->whereBelongsTo($user, 'author')->exists();
    }

    /**
     * Public URL of the thumbnail.
     */
    public function thumbnailUrl(): string
    {
        return Storage::disk('public')->url($this->thumbnail_path);
    }

    /**
     * Public URL of the large image.
     */
    public function largeUrl(): string
    {
        return Storage::disk('public')->url($this->large_path);
    }

    /**
     * Dimension of the image, for example "800 × 600".
     */
    public function dimension(): string
    {
        return $this->width.' × '.$this->height;
    }

    /**
     * Scope keeping only the images of the given category.
     * Without category (null), every image is kept: this scope is
     * shared by the catalogue and the ranking to filter their images.
     *
     * @param  Builder<Image>  $query
     * @return Builder<Image>
     */
    public function scopeInCategory(Builder $query, ?Category $category): Builder
    {
        return $query->when($category, fn (Builder $query) => $query->where('category', $category));
    }

    /**
     * Scope selecting a random sample of images, with their author.
     *
     * @param  Builder<Image>  $query
     * @return Builder<Image>
     */
    public function scopeRandomSelection(Builder $query, int $count): Builder
    {
        return $query->with('author')->inRandomOrder()->limit($count);
    }
}
