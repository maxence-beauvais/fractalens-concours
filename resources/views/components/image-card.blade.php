{{--
    Card presenting a fractal image: thumbnail, title, author and average rating.
    Usage: <x-image-card :image="$image"/>
--}}
@props(['image'])
<article {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200']) }}>
    @if ($image->thumbnailUrl())
        <img src="{{ $image->thumbnailUrl() }}" alt="{{ $image->title }}"
             class="aspect-4/3 w-full object-cover" loading="lazy">
    @else
        <div class="aspect-4/3 w-full flex items-center justify-center bg-linear-to-br from-amber-500 to-rose-700 text-4xl text-white/80">
            <i class="fa-solid fa-snowflake"></i>
        </div>
    @endif

    <div class="p-4">
        <h3 class="font-semibold text-stone-900 truncate">{{ $image->title }}</h3>
        <p class="text-sm text-stone-500">par {{ $image->author->name }}</p>
        <x-rating :value="$image->average_rating" class="mt-2"/>
    </div>
</article>
