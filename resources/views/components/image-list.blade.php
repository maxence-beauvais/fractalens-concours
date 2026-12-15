{{--
    Grid of image cards, with a message when there is no image to show.
    Usage: <x-image-list :images="$images" empty="Aucune image."/>
--}}
@props(['images', 'empty' => 'Aucune image pour le moment.'])
@if ($images->isEmpty())
    <p {{ $attributes->merge(['class' => 'rounded-lg bg-white p-6 text-center text-stone-500 ring-1 ring-stone-200']) }}>
        {{ $empty }}
    </p>
@else
    <div {{ $attributes->merge(['class' => 'stagger grid gap-6 sm:grid-cols-2 lg:grid-cols-3']) }}>
        @foreach ($images as $image)
            <x-image-card :image="$image"/>
        @endforeach
    </div>
@endif
