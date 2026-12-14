<?php

namespace Tests\Feature;

use App\Enums\Category;
use App\Models\Image;
use App\Models\User;
use Database\Seeders\ImageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_images_table_has_all_the_columns_of_the_complete_model(): void
    {
        $this->assertTrue(Schema::hasColumns('images', [
            'id', 'title', 'description', 'command_line', 'width', 'height', 'category',
            'thumbnail_path', 'large_path', 'user_id', 'created_at',
        ]));
    }

    public function test_category_is_cast_to_the_enum(): void
    {
        $image = Image::factory()->category(Category::Mandelbrot)->create();

        $this->assertSame(Category::Mandelbrot, $image->fresh()->category);
        $this->assertDatabaseHas('images', ['id' => $image->id, 'category' => 'mandelbrot']);
    }

    public function test_categories_have_a_label(): void
    {
        $this->assertSame(['Julia', 'Mandelbrot', 'Libre'], array_map(
            fn (Category $category): string => $category->label(),
            Category::cases(),
        ));
    }

    public function test_dimension_and_urls_of_an_image(): void
    {
        $image = Image::factory()->make([
            'width' => 800,
            'height' => 600,
            'thumbnail_path' => 'images/thumbnail/a.png',
            'large_path' => 'images/large/a.png',
        ]);

        $this->assertSame('800 × 600', $image->dimension());
        $this->assertStringEndsWith('/storage/images/thumbnail/a.png', $image->thumbnailUrl());
        $this->assertStringEndsWith('/storage/images/large/a.png', $image->largeUrl());
    }

    public function test_images_are_deleted_with_their_author(): void
    {
        $image = Image::factory()->create();

        $image->author->delete();

        $this->assertModelMissing($image);
    }

    public function test_seeder_stores_both_files_of_each_image(): void
    {
        Storage::fake('public');

        $this->seed(ImageSeeder::class);

        $this->assertGreaterThanOrEqual(6, Image::count());
        $this->assertSame(6, User::count());
        Image::all()->each(function (Image $image): void {
            Storage::disk('public')->assertExists([$image->thumbnail_path, $image->large_path]);
        });
    }
}
