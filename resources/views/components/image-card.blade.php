{{--
    Card presenting a fractal image: thumbnail, title, author, submission date and average rating.
    The whole card is a link to the details page of the image.
    Usage: <x-image-card :image="$image"/>
--}}
@props(['image'])
<a href="{{ route('images.show', $image) }}"
    {{ $attributes->merge(['class' => 'group block overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:shadow-md hover:ring-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500']) }}>
    <img src="{{ $image->thumbnailUrl() }}" alt="{{ $image->title }}"
         class="aspect-4/3 w-full object-cover bg-stone-200" loading="lazy">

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
