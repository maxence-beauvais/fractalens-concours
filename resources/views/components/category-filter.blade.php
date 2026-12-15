{{--
    Links filtering a list of images by category, shared by the catalogue and the ranking.
    Each link reloads the current page with the "category" parameter of the query string
    (the other parameters are kept, except the page number).
    Usage: <x-category-filter :current="$category"/>
--}}
@props(['current' => null])
@php
    $links = ['Toutes' => null];
    foreach (App\Enums\Category::cases() as $category) {
        $links[$category->label()] = $category;
    }
@endphp
<nav aria-label="Filtrer par catégorie" {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>
    @foreach ($links as $label => $category)
        @php($active = $current === $category)
        <a href="{{ request()->fullUrlWithQuery(['category' => $category?->value, 'page' => null]) }}"
           @if ($active) aria-current="page" @endif
            @class([
                'inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-sm font-medium transition duration-200',
                'bg-fractal bg-left text-white shadow-md shadow-orange-500/20' => $active,
                'bg-white text-stone-700 ring-1 ring-stone-200 hover:ring-amber-400 hover:-translate-y-0.5' => ! $active,
            ])>
            @if ($category)
                <i class="fa-solid fa-tag"></i>
            @endif
            {{ $label }}
        </a>
    @endforeach
</nav>
