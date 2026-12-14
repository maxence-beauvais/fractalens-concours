<?php

namespace App\Http\Requests;

use App\Enums\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation of the form used to submit a fractal image.
 */
class StoreImageRequest extends FormRequest
{
    /** Allowed formats for the uploaded images. */
    private const array IMAGE_FORMATS = ['png', 'jpg', 'jpeg', 'gif', 'webp'];

    /**
     * Determine if the user is authorized to make this request.
     *
     * Access to the route is already restricted to the authenticated
     * users by the "auth" middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * The maximum sizes (in kilobytes) must stay below the "upload_max_filesize"
     * value of php.ini (2 MB by default).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'command_line' => ['required', 'string', 'max:1000'],
            'width' => ['required', 'integer', 'min:1', 'max:10000'],
            'height' => ['required', 'integer', 'min:1', 'max:10000'],
            'category' => ['required', Rule::enum(Category::class)],
            'thumbnail' => ['required', 'image', 'mimes:'.implode(',', self::IMAGE_FORMATS), 'max:1024'],
            'large' => ['required', 'image', 'mimes:'.implode(',', self::IMAGE_FORMATS), 'max:2048'],
        ];
    }
}
