<?php

namespace App\Enums;

/**
 * Category of a fractal image submitted to the contest.
 */
enum Category: string
{
    case Julia = 'julia';
    case Mandelbrot = 'mandelbrot';
    case Libre = 'libre';

    /**
     * Name of the category, as displayed to the users.
     */
    public function label(): string
    {
        return match ($this) {
            self::Julia => 'Julia',
            self::Mandelbrot => 'Mandelbrot',
            self::Libre => 'Libre',
        };
    }
}
