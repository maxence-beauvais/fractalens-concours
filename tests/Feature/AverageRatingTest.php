<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AverageRatingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_average_rating_is_no_longer_stored(): void
    {
        $this->assertFalse(Schema::hasColumn('images', 'average_rating'));
    }

    public function test_the_average_rating_is_computed_from_the_reviews(): void
    {
        $image = Image::factory()->create();
        Review::factory()->for($image)->rating(3)->create();
        Review::factory()->for($image)->rating(4)->create();
        Review::factory()->for($image)->rating(4)->create();

        $image = Image::find($image->id);

        $this->assertEqualsWithDelta(11 / 3, $image->average_rating, 0.001);
        $this->assertSame(3, $image->reviews_count);
    }

    public function test_an_image_without_review_has_no_average_rating(): void
    {
        $image = Image::find(Image::factory()->create()->id);

        $this->assertNull($image->average_rating);
        $this->assertSame(0, $image->reviews_count);
    }

    public function test_the_average_rating_only_counts_the_reviews_of_the_image(): void
    {
        [$first, $second] = Image::factory(2)->create();
        Review::factory()->for($first)->rating(5)->create();
        Review::factory()->for($second)->rating(1)->create();

        $this->assertSame(5.0, Image::find($first->id)->average_rating);
        $this->assertSame(1.0, Image::find($second->id)->average_rating);
    }

    public function test_the_average_rating_follows_the_reviews(): void
    {
        $image = Image::factory()->create();
        $review = Review::factory()->for($image)->rating(2)->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('reviews.store', $image), ['rating' => 4, 'content' => 'Très réussie.']);
        $this->assertSame(3.0, Image::find($image->id)->average_rating);

        $review->update(['rating' => 5]);
        $this->assertSame(4.5, Image::find($image->id)->average_rating);

        $review->delete();
        $this->assertSame(4.0, Image::find($image->id)->average_rating);
    }

    public function test_the_details_page_and_the_cards_display_the_computed_average(): void
    {
        $image = Image::factory()->create();
        Review::factory()->for($image)->rating(3)->create();
        Review::factory()->for($image)->rating(4)->create();

        $this->get(route('images.show', $image))->assertSee('3,5 / 5');
        $this->get(route('home'))->assertSee('3,5 / 5');
        $this->actingAs($image->author)->get(route('profile.show'))->assertSee('3,5 / 5');
    }
}
