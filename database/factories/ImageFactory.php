<?php

namespace Database\Factories;

use App\Models\Image;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->words(fake()->numberBetween(2, 4), true)),
            'thumbnail_path' => null,
            'average_rating' => fake()->optional(0.8)->randomFloat(1, 0, 5),
            'user_id' => User::factory(),
        ];
    }

    /**
     * Indicate that the image has not been rated yet.
     */
    public function unrated(): static
    {
        return $this->state(fn () => ['average_rating' => null]);
    }
}
