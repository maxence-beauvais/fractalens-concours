<?php

namespace Database\Factories;

use App\Enums\Category;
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
     * The files do not exist: use the seeder to get real images.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category = fake()->randomElement(Category::cases());
        $width = fake()->randomElement([600, 800, 1024]);
        $height = fake()->randomElement([600, 800]);

        return [
            'title' => ucfirst(fake()->words(fake()->numberBetween(2, 4), true)),
            'description' => fake()->paragraph(),
            'command_line' => $this->commandLine($category, $width, $height),
            'width' => $width,
            'height' => $height,
            'category' => $category,
            'thumbnail_path' => Image::THUMBNAIL_DIRECTORY.'/'.fake()->uuid().'.png',
            'large_path' => Image::LARGE_DIRECTORY.'/'.fake()->uuid().'.png',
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

    /**
     * Indicate the category of the image.
     */
    public function category(Category $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => $category,
            'command_line' => $this->commandLine($category, $attributes['width'], $attributes['height']),
        ]);
    }

    /**
     * Builds a plausible FractaLens command line.
     */
    private function commandLine(Category $category, int $width, int $height): string
    {
        $sequence = match ($category) {
            Category::Julia => '--julia -0.4+0.6i',
            Category::Mandelbrot => '--mandelbrot',
            Category::Libre => '--multibrot 3',
        };

        return "java -jar fractalens.jar {$sequence} --width {$width} --height {$height} "
            .'--iterations 250 --scale 0.004 --palette grey --output fractal.png';
    }
}
