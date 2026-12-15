<?php

namespace Database\Factories;

use App\Models\Image;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => fake()->paragraph(),
            'rating' => fake()->numberBetween(Review::MIN_RATING, Review::MAX_RATING),
            'user_id' => User::factory(),
            'image_id' => Image::factory(),
        ];
    }

    /**
     * Indicate the rating of the review.
     */
    public function rating(int $rating): static
    {
        return $this->state(fn () => ['rating' => $rating]);
    }
}
