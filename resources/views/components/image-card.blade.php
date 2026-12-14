{{--
    Card presenting a fractal image: thumbnail, title, author, submission date and average rating.
    Usage: <x-image-card :image="$image"/>
--}}
@props(['image'])
<article {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200']) }}>
    <img src="{{ $image->thumbnailUrl() }}" alt="{{ $image->title }}"
         class="aspect-4/3 w-full object-cover bg-stone-200" loading="lazy">

    <div class="p-4">
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-semibold text-stone-900 truncate">{{ $image->title }}</h3>
            <x-category-badge :category="$image->category" class="shrink-0"/>
        </div>
        <p class="text-sm text-stone-500">
            par {{ $image->author->name }},
            <time datetime="{{ $image->created_at->toDateString() }}">le {{ $image->created_at->isoFormat('LL') }}</time>
        </p>
        <x-rating :value="$image->average_rating" class="mt-2"/>
    </div>
</article>
