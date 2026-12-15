<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\ReviewSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReviewModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_reviews_table_has_all_the_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('reviews', [
            'id', 'user_id', 'image_id', 'content', 'rating', 'created_at', 'updated_at',
        ]));
    }

    public function test_review_belongs_to_its_author_and_its_image(): void
    {
        $author = User::factory()->create();
        $image = Image::factory()->create();

        $review = Review::factory()->for($author, 'author')->for($image)->create();

        $this->assertTrue($review->author->is($author));
        $this->assertTrue($review->image->is($image));
        $this->assertTrue($author->reviews->first()->is($review));
        $this->assertTrue($image->reviews->first()->is($review));
    }

    public function test_a_user_cannot_give_two_reviews_on_the_same_image(): void
    {
        $author = User::factory()->create();
        $image = Image::factory()->create();
        Review::factory()->for($author, 'author')->for($image)->create();

        $this->expectException(UniqueConstraintViolationException::class);

        Review::factory()->for($author, 'author')->for($image)->create();
    }

    public function test_a_user_can_review_several_images_and_an_image_can_have_several_reviews(): void
    {
        $author = User::factory()->create();
        $image = Image::factory()->create();

        Review::factory()->for($author, 'author')->count(2)->create();
        Review::factory()->for($image)->count(2)->create();

        $this->assertCount(2, $author->reviews);
        $this->assertCount(2, $image->reviews);
    }

    public function test_is_reviewed_by_tells_whether_the_user_has_reviewed_the_image(): void
    {
        $reviewer = User::factory()->create();
        $image = Image::factory()->create();

        $this->assertFalse($image->isReviewedBy($reviewer));

        Review::factory()->for($reviewer, 'author')->for($image)->create();

        $this->assertTrue($image->isReviewedBy($reviewer));
        $this->assertFalse($image->isReviewedBy(User::factory()->create()));
    }

    public function test_reviews_are_deleted_with_their_image_or_their_author(): void
    {
        $image = Image::factory()->create();
        $author = User::factory()->create();
        Review::factory()->for($image)->create();
        Review::factory()->for($author, 'author')->create();

        $image->delete();
        $author->delete();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_seeded_reviews_respect_the_rules_of_the_contest(): void
    {
        $users = User::factory(4)->create();
        $users->each(fn (User $user) => Image::factory(2)->for($user, 'author')->create());

        $this->seed(ReviewSeeder::class);

        foreach (Review::with('image')->get() as $review) {
            $this->assertNotSame($review->image->user_id, $review->user_id);
            $this->assertGreaterThanOrEqual(Review::MIN_RATING, $review->rating);
            $this->assertLessThanOrEqual(Review::MAX_RATING, $review->rating);
        }
    }
}
