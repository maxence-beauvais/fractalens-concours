<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_accessible_to_guests(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Règles de participation')
            ->assertSee('Connexion')
            ->assertDontSee('Mes images');
    }

    public function test_home_page_shows_title_author_and_rating_of_images(): void
    {
        $image = Image::factory()->create(['title' => 'Julia dorée']);
        Review::factory()->for($image)->rating(4)->create();
        Review::factory()->for($image)->rating(5)->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Julia dorée')
            ->assertSee($image->author->name)
            ->assertSee('4,5 / 5');
    }

    public function test_home_page_shows_at_most_six_random_images(): void
    {
        Image::factory(10)->create();

        $response = $this->get(route('home'));

        $this->assertCount(6, $response->viewData('randomImages'));
    }

    public function test_unrated_image_is_displayed_as_such(): void
    {
        Image::factory()->create();

        $this->get(route('home'))->assertSee('Pas encore noté');
    }

    public function test_authenticated_user_sees_their_own_images(): void
    {
        $user = User::factory()->create();
        Image::factory()->for($user, 'author')->create(['title' => 'Mon Mandelbrot']);
        Image::factory()->create(['title' => 'Image d\'un autre']);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk()->assertSee('Mes images');
        $this->assertSame(['Mon Mandelbrot'], $response->viewData('myImages')->pluck('title')->all());
    }

    public function test_an_image_belongs_to_its_author(): void
    {
        $user = User::factory()->create();
        $image = Image::factory()->for($user, 'author')->create();

        $this->assertTrue($image->author->is($user));
        $this->assertTrue($user->images->contains($image));
    }
}
