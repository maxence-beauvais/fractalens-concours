<?php

namespace App\Models;

use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A review given by a user on a fractal image: a text and a rating.
 *
 * A user gives at most one review per image (unique index on
 * user_id and image_id). The author and the image are not fillable:
 * they are set through the relations, never from a form.
 *
 * @property int $id
 * @property int $user_id
 * @property int $image_id
 * @property string $content
 * @property int $rating
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
#[Fillable(['content', 'rating'])]
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    /** Lowest rating that can be given to an image. */
    public const int MIN_RATING = 1;

    /** Highest rating that can be given to an image. */
    public const int MAX_RATING = 5;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    /**
     * The user who wrote the review.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The image the review is about.
     *
     * @return BelongsTo<Image, $this>
     */
    public function image(): BelongsTo
    {
        return $this->belongsTo(Image::class);
    }
}
