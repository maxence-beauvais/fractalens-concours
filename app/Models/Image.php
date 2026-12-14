<?php

namespace App\Models;

use Database\Factories\ImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * A fractal image submitted to the contest.
 *
 * This is the minimal model used by the home page (Sprint 8).
 *
 * @property int $id
 * @property string $title
 * @property string|null $thumbnail_path
 * @property float|null $average_rating
 * @property int $user_id
 */
#[Fillable(['title', 'thumbnail_path', 'average_rating'])]
class Image extends Model
{
    /** @use HasFactory<ImageFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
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
     * Public URL of the thumbnail, or null if the image has none.
     */
    public function thumbnailUrl(): ?string
    {
        return $this->thumbnail_path === null
            ? null
            : Storage::disk('public')->url($this->thumbnail_path);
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
