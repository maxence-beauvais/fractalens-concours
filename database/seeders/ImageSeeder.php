<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeds fake fractal images, with a real Julia set thumbnail for each one
 * (when the GD extension is available).
 */
class ImageSeeder extends Seeder
{
    /** Width of the generated thumbnails, in pixels. */
    private const int WIDTH = 240;

    /** Height of the generated thumbnails, in pixels. */
    private const int HEIGHT = 180;

    /** Maximum number of iterations used to compute a thumbnail. */
    private const int MAX_ITERATIONS = 60;

    /**
     * Constants c giving nice Julia sets.
     *
     * @var list<array{float, float}>
     */
    private const array JULIA_CONSTANTS = [
        [-0.4, 0.6], [0.285, 0.01], [-0.8, 0.156], [-0.7269, 0.1889],
        [0.355, 0.355], [-0.70176, -0.3842], [-0.835, -0.2321], [0.37, 0.1],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Each fake author submits between 1 and 3 images.
        User::factory(6)->create()->each(function (User $author): void {
            Image::factory(fake()->numberBetween(1, 3))
                ->for($author, 'author')
                ->create(['thumbnail_path' => $this->generateThumbnail()]);
        });
    }

    /**
     * Draws a random Julia set and stores it on the public disk.
     *
     * @return string|null the path of the stored file, or null if GD is not available
     */
    private function generateThumbnail(): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        [$cRe, $cIm] = fake()->randomElement(self::JULIA_CONSTANTS);
        $from = [fake()->numberBetween(0, 255), fake()->numberBetween(0, 255), fake()->numberBetween(0, 255)];
        $to = [fake()->numberBetween(0, 255), fake()->numberBetween(0, 255), fake()->numberBetween(0, 255)];
        $scale = 3.2 / self::WIDTH;

        $image = imagecreatetruecolor(self::WIDTH, self::HEIGHT);

        for ($row = 0; $row < self::HEIGHT; $row++) {
            for ($column = 0; $column < self::WIDTH; $column++) {
                $re = ($column - self::WIDTH / 2) * $scale;
                $im = (self::HEIGHT / 2 - $row) * $scale;
                $iterations = 0;

                while ($iterations < self::MAX_ITERATIONS && $re * $re + $im * $im <= 4) {
                    [$re, $im] = [$re * $re - $im * $im + $cRe, 2 * $re * $im + $cIm];
                    $iterations++;
                }

                imagesetpixel($image, $column, $row, $this->colorFor($image, $iterations, $from, $to));
            }
        }

        ob_start();
        imagepng($image);
        $path = 'images/thumbnail/'.Str::uuid().'.png';
        Storage::disk('public')->put($path, (string) ob_get_clean());

        return $path;
    }

    /**
     * Computes the gradient color associated with a number of iterations.
     *
     * @param  array{int, int, int}  $from
     * @param  array{int, int, int}  $to
     */
    private function colorFor(\GdImage $image, int $iterations, array $from, array $to): int
    {
        if ($iterations === self::MAX_ITERATIONS) {
            return imagecolorallocate($image, 0, 0, 0);
        }

        $ratio = sqrt($iterations / self::MAX_ITERATIONS);
        [$r, $g, $b] = array_map(
            fn (int $start, int $end): int => (int) round($start + $ratio * ($end - $start)),
            $from,
            $to,
        );

        return imagecolorallocate($image, $r, $g, $b);
    }
}
