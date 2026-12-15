<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /** Highest number of reviews given on each image. */
    private const int MAX_REVIEWS_PER_IMAGE = 4;

    /**
     * Run the database seeds.
     *
     * Each image receives a few reviews from distinct users who are not its
     * author, which respects the rules of the contest (one review per user
     * and per image, no review on one's own image).
     */
    public function run(): void
    {
        $users = User::all();

        Image::all()->each(function (Image $image) use ($users): void {
            $reviewers = $users
                ->reject(fn (User $user): bool => $user->id === $image->user_id)
                ->shuffle()
                ->take(fake()->numberBetween(0, self::MAX_REVIEWS_PER_IMAGE));

            foreach ($reviewers as $reviewer) {
                Review::factory()
                    ->for($reviewer, 'author')
                    ->for($image)
                    ->create(['created_at' => fake()->dateTimeBetween($image->created_at)]);
            }
        });
    }
}
