<?php

namespace Tests\Feature;

use App\Enums\Category;
use App\Models\Image;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageSubmissionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Valid data of the submission form.
     *
     * @return array<string, mixed>
     */
    private function validData(): array
    {
        return [
            'title' => 'Mandelbrot doré',
            'description' => 'Le célèbre ensemble de Mandelbrot.',
            'command_line' => 'java -jar fractalens.jar --mandelbrot --width 800 --height 600',
            'width' => 800,
            'height' => 600,
            'category' => Category::Mandelbrot->value,
            'thumbnail' => UploadedFile::fake()->image('thumbnail.png', 240, 180),
            'large' => UploadedFile::fake()->image('large.png', 800, 600),
        ];
    }

    public function test_guest_cannot_access_the_submission_page(): void
    {
        $this->get(route('images.create'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_submit_an_image(): void
    {
        Storage::fake('public');

        $this->post(route('images.store'), $this->validData())->assertRedirect(route('login'));

        $this->assertSame(0, Image::count());
        Storage::disk('public')->assertDirectoryEmpty('images');
    }

    public function test_submission_form_is_displayed_with_all_its_fields(): void
    {
        $response = $this->actingAs(User::factory()->create())->get(route('images.create'));

        $response->assertOk()->assertSee('enctype="multipart/form-data"', false);
        foreach (['title', 'description', 'command_line', 'width', 'height', 'category', 'thumbnail', 'large'] as $field) {
            $response->assertSee('name="'.$field.'"', false);
        }
        foreach (Category::cases() as $category) {
            $response->assertSee($category->label());
        }
    }

    public function test_submission_form_is_reachable_from_the_profile_page(): void
    {
        $this->actingAs(User::factory()->create())->get(route('profile.show'))
            ->assertSee(route('images.create'));
    }

    public function test_user_can_submit_an_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('images.store'), $this->validData())
            ->assertRedirect(route('profile.show'))
            ->assertSessionHas('status', 'image-submitted');

        $image = $user->images()->sole();
        $this->assertSame('Mandelbrot doré', $image->title);
        $this->assertSame(Category::Mandelbrot, $image->category);
        $this->assertSame([800, 600], [$image->width, $image->height]);
        Storage::disk('public')->assertExists([$image->thumbnail_path, $image->large_path]);
    }

    public function test_all_fields_are_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('images.store'), [])
            ->assertSessionHasErrors(['title', 'description', 'command_line', 'width', 'height', 'category', 'thumbnail', 'large']);
    }

    public function test_category_must_be_julia_mandelbrot_or_libre(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('images.store'), ['category' => 'sierpinski'] + $this->validData())
            ->assertSessionHasErrors('category');
    }

    public function test_dimension_must_be_positive_integers(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('images.store'), ['width' => 0, 'height' => 'abc'] + $this->validData())
            ->assertSessionHasErrors(['width', 'height']);
    }

    public function test_uploaded_files_must_be_images_of_limited_size(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('images.store'), [
                'thumbnail' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
                'large' => UploadedFile::fake()->image('large.png')->size(3000),
            ] + $this->validData())
            ->assertSessionHasErrors(['thumbnail', 'large']);
    }

    public function test_validation_errors_are_displayed_in_french(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('images.create'))
            ->followingRedirects()
            ->post(route('images.store'), ['title' => ''])
            ->assertSee('Le champ titre est obligatoire.')
            ->assertSee('Le champ ligne de commande est obligatoire.');
    }
}
