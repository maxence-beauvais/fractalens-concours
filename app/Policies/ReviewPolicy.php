<?php

namespace App\Policies;

use App\Models\Image;
use App\Models\Review;
use App\Models\User;

/**
 * Authorization rules about the reviews given on the images.
 */
class ReviewPolicy
{
    /**
     * An administrator is allowed to update or delete any review.
     * Returning null lets the other methods of the policy decide.
     *
     * The creation of a review is left to the create() method, so that
     * nobody, an administrator included, can give two reviews on the same
     * image (the unique index of the "reviews" table would refuse it).
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($ability === 'create') {
            return null;
        }

        return $user->isAdmin() ? true : null;
    }

    /**
     * Determine whether the user can give a review on the given image:
     * they must not be its author (unless they are an administrator),
     * and must not have already reviewed it.
     */
    public function create(User $user, Image $image): bool
    {
        if ($image->isReviewedBy($user)) {
            return false;
        }

        return $user->isAdmin() || ! $image->author()->is($user);
    }

    /**
     * Determine whether the user can update the given review:
     * only its author is allowed to (or an administrator).
     */
    public function update(User $user, Review $review): bool
    {
        return $review->author()->is($user);
    }

    /**
     * Determine whether the user can delete the given review:
     * only its author is allowed to (or an administrator).
     */
    public function delete(User $user, Review $review): bool
    {
        return $review->author()->is($user);
    }
}
