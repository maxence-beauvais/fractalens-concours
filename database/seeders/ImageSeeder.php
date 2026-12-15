<?php

namespace Database\Seeders;

use App\Enums\Category;
use App\Models\Image;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeds fake fractal images. For each image, a real fractal (Julia set,
 * Mandelbrot set or Burning Ship, depending on its category) is drawn and
 * stored as a thumbnail and as a large image, when GD is available.
 */
class ImageSeeder extends Seeder
{
    /** Size of the generated thumbnails, in pixels. */
    private const array THUMBNAIL_SIZE = [240, 180];

    /** Size of the generated large images, in pixels. */
    private const array LARGE_SIZE = [640, 480];

    /** Maximum number of iterations used to draw a fractal. */
    private const int MAX_ITERATIONS = 80;

    /**
     * Constants c giving nice Julia sets.
     *
     * @var list<array{float, float}>
     */
    private const array JULIA_CONSTANTS = [
        [-0.4, 0.6], [0.285, 0.01], [-0.8, 0.156], [-0.7269, 0.1889],
        [0.355, 0.355], [-0.70176, -0.3842], [-0.835, -0.2321], [0.37, 0.1],
    ];

    /** 1×1 transparent PNG, used when GD is not available. */
    private const string PLACEHOLDER_PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Each fake author submits between 1 and 3 images.
        User::factory(6)->create()->each(function (User $author): void {
            for ($i = fake()->numberBetween(1, 3); $i > 0; $i--) {
                $this->createImage($author);
            }
        });
    }

    /**
     * Creates an image of the given author, with its drawn files.
     */
    private function createImage(User $author): void
    {
        $category = fake()->randomElement(Category::cases());
        $parameters = [
            'c' => fake()->randomElement(self::JULIA_CONSTANTS),
            'from' => [fake()->numberBetween(0, 255), fake()->numberBetween(0, 255), fake()->numberBetween(0, 255)],
            'to' => [fake()->numberBetween(0, 255), fake()->numberBetween(0, 255), fake()->numberBetween(0, 255)],
        ];

        // The dimension is given before the category, so that the command line
        // built by the category state matches the real size of the image.
        Image::factory()
            ->for($author, 'author')
            ->state(['width' => self::LARGE_SIZE[0], 'height' => self::LARGE_SIZE[1]])
            ->category($category)
            ->create([
                'thumbnail_path' => $this->store(Image::THUMBNAIL_DIRECTORY, $category, $parameters, self::THUMBNAIL_SIZE),
                'large_path' => $this->store(Image::LARGE_DIRECTORY, $category, $parameters, self::LARGE_SIZE),
            ]);
    }

    /**
     * Draws a fractal and stores it as a PNG file on the public disk.
     *
     * @param  array{c: array{float, float}, from: array{int, int, int}, to: array{int, int, int}}  $parameters
     * @param  array{int, int}  $size
     * @return string the path of the stored file
     */
    private function store(string $directory, Category $category, array $parameters, array $size): string
    {
        $path = $directory.'/'.Str::uuid().'.png';
        $content = extension_loaded('gd')
            ? $this->draw($category, $parameters, ...$size)
            : base64_decode(self::PLACEHOLDER_PNG);

        Storage::disk('public')->put($path, $content);

        return $path;
    }

    /**
     * Draws a fractal of the given category and returns the PNG data.
     *
     * @param  array{c: array{float, float}, from: array{int, int, int}, to: array{int, int, int}}  $parameters
     */
    private function draw(Category $category, array $parameters, int $width, int $height): string
    {
        // The whole fractal fits in a 3.2 unit wide window of the complex plane.
        $scale = 3.2 / $width;
        $centerRe = $category === Category::Julia ? 0.0 : -0.6;
        $image = imagecreatetruecolor($width, $height);

        for ($row = 0; $row < $height; $row++) {
            for ($column = 0; $column < $width; $column++) {
                $re = $centerRe + ($column - $width / 2) * $scale;
                $im = ($height / 2 - $row) * $scale;
                $iterations = $this->iterations($category, $re, $im, $parameters['c']);
                imagesetpixel($image, $column, $row, $this->colorFor($image, $iterations, $parameters['from'], $parameters['to']));
            }
        }

        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    /**
     * Number of iterations before the sequence of the given category diverges
     * from the point re + i·im (MAX_ITERATIONS if it does not diverge).
     *
     * @param  array{float, float}  $c
     */
    private function iterations(Category $category, float $re, float $im, array $c): int
    {
        // Julia: z0 = point and c fixed; Mandelbrot and Burning Ship: z0 = 0 and c = point.
        [$zRe, $zIm, $cRe, $cIm] = $category === Category::Julia
            ? [$re, $im, $c[0], $c[1]]
            : [0.0, 0.0, $re, $im];
        $iterations = 0;

        while ($iterations < self::MAX_ITERATIONS && $zRe * $zRe + $zIm * $zIm <= 4) {
            if ($category === Category::Libre) {
                // Burning Ship: absolute values of the parts before squaring.
                [$zRe, $zIm] = [abs($zRe), -abs($zIm)];
            }
            [$zRe, $zIm] = [$zRe * $zRe - $zIm * $zIm + $cRe, 2 * $zRe * $zIm + $cIm];
            $iterations++;
        }

        return $iterations;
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
