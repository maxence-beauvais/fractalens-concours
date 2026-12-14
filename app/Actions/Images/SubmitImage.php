<?php

namespace App\Actions\Images;

use App\Models\Image;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Submits a fractal image to the contest: stores the uploaded files in the
 * dedicated directories of the public disk, then saves the image, with the
 * paths of its files, in the database.
 */
class SubmitImage
{
    /** Disk on which the image files are stored. */
    public const string DISK = 'public';

    /**
     * Stores the files and creates the image submitted by the given author.
     *
     * @param  array{title: string, description: string, command_line: string, width: int, height: int, category: string}  $data
     *
     * @throws Throwable if the image cannot be saved (the stored files are then deleted)
     */
    public function handle(User $author, array $data, UploadedFile $thumbnail, UploadedFile $large): Image
    {
        $paths = [
            'thumbnail_path' => $thumbnail->store(Image::THUMBNAIL_DIRECTORY, self::DISK),
            'large_path' => $large->store(Image::LARGE_DIRECTORY, self::DISK),
        ];

        try {
            return $author->images()->create([...$data, ...$paths]);
        } catch (Throwable $exception) {
            // Do not keep files that are not referenced by any image.
            Storage::disk(self::DISK)->delete(array_values($paths));

            throw $exception;
        }
    }
}
