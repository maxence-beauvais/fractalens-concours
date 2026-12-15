{{--
    Links filtering a list of images by category, shared by the catalogue and the ranking.
    Each link reloads the current page with the "category" parameter of the query string
    (the other parameters are kept, except the page number). The first link (null) shows every category.
    Usage: <x-category-filter :current="$category"/>
--}}
@props(['current' => null])

<nav aria-label="Filtrer par catégorie" {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>
    @foreach ([null, ...App\Enums\Category::cases()] as $category)
        <a href="{{ request()->fullUrlWithQuery(['category' => $category?->value, 'page' => null]) }}"
           @if ($current === $category) aria-current="page" @endif
            @class([
                'inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-sm font-medium transition duration-200',
                'bg-fractal bg-left text-white shadow-md shadow-orange-500/20' => $current === $category,
                'bg-white text-stone-700 ring-1 ring-stone-200 hover:ring-amber-400 hover:-translate-y-0.5' => $current !== $category,
            ])>
            @if ($category)
                <i class="fa-solid fa-tag"></i>
            @endif
            {{ $category?->label() ?? 'Toutes' }}
        </a>
    @endforeach
</nav>
