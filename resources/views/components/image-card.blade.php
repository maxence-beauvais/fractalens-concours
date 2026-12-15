{{--
    Card presenting a fractal image: thumbnail, title, author, submission date and average rating.
    The whole card is a link to the details page of the image.
    Usage: <x-image-card :image="$image"/>
--}}
@props(['image'])
<a href="{{ route('images.show', $image) }}" data-tilt
    {{ $attributes->merge(['class' => 'spotlight group block overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200 transition duration-200 ease-out will-change-transform hover:-translate-y-1 hover:shadow-[0_20px_45px_-12px_rgb(234_88_12/0.45)] hover:ring-2 hover:ring-orange-400 focus:outline-none focus:ring-2 focus:ring-amber-500']) }}>
    <div class="overflow-hidden bg-stone-200">
        <img src="{{ $image->thumbnailUrl() }}" alt="{{ $image->title }}"
             class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
    </div>

    <div class="p-4">
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-semibold text-stone-900 truncate group-hover:text-amber-700">{{ $image->title }}</h3>
            <x-category-badge :category="$image->category" class="shrink-0"/>
        </div>
        <p class="text-sm text-stone-500">
            par {{ $image->author->name }},
            <time datetime="{{ $image->created_at->toDateString() }}">le {{ $image->created_at->isoFormat('LL') }}</time>
        </p>
        <x-rating :value="$image->average_rating" class="mt-2"/>
    </div>
</a>
