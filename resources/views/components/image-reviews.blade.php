{{--
    Reviews section of the details page of an image: the form to give a review
    (when the user is allowed to, see ReviewPolicy::create) and the list of the reviews.
    Usage: <x-image-reviews :image="$image" :reviews="$reviews"/>
--}}
@props(['image', 'reviews'])
<section id="avis" {{ $attributes->merge(['class' => 'scroll-mt-24']) }}>
    <h2 class="text-2xl font-semibold text-stone-900 mb-6">
        <i class="fa-solid fa-comments text-amber-600"></i> Avis ({{ $reviews->count() }})
    </h2>

    <div class="grid gap-8 lg:grid-cols-5">
        <div class="lg:col-span-2">
            @auth
                @can('create', [App\Models\Review::class, $image])
                    <x-form.card title="Donner mon avis">
                        <x-review-form :action="route('reviews.store', $image)"/>
                    </x-form.card>
                @elseif ($image->author()->is(auth()->user()))
                    <p class="rounded-lg bg-white p-6 text-center text-stone-500 ring-1 ring-stone-200">
                        Vous ne pouvez pas donner d'avis sur votre propre image.
                    </p>
                @else
                    <p class="rounded-lg bg-white p-6 text-center text-stone-500 ring-1 ring-stone-200">
                        Vous avez déjà donné votre avis sur cette image : vous pouvez le modifier ou le supprimer.
                    </p>
                @endcan
            @else
                <p class="rounded-lg bg-white p-6 text-center text-stone-500 ring-1 ring-stone-200">
                    <a href="{{ route('login') }}" class="text-amber-700 underline">Connectez-vous</a>
                    pour donner votre avis sur cette image.
                </p>
            @endauth
        </div>

        <div class="stagger space-y-4 lg:col-span-3">
            @forelse ($reviews as $review)
                <x-review-card :review="$review"/>
            @empty
                <p class="rounded-lg bg-white p-6 text-center text-stone-500 ring-1 ring-stone-200">
                    Aucun avis pour le moment.
                </p>
            @endforelse
        </div>
    </div>
</section>
