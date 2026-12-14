{{--
    Badge displaying the category of an image.
    Usage: <x-category-badge :category="$image->category"/>
--}}
@props(['category'])
<span {{ $attributes->class([
    'inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium',
    'bg-sky-100 text-sky-800' => $category === App\Enums\Category::Julia,
    'bg-violet-100 text-violet-800' => $category === App\Enums\Category::Mandelbrot,
    'bg-emerald-100 text-emerald-800' => $category === App\Enums\Category::Libre,
]) }}>
    <i class="fa-solid fa-tag"></i>
    {{ $category->label() }}
</span>
