<x-layout.app title="Modifier un avis">
    <x-form.card title="Modifier l'avis" class="mx-auto max-w-2xl">
        <x-slot:subtitle>
            Avis de {{ $review->author->name }} sur l'image
            <a href="{{ route('images.show', $review->image) }}#avis" class="text-amber-700 underline">{{ $review->image->title }}</a>.
        </x-slot:subtitle>

        <x-review-form :action="route('reviews.update', $review)" method="PUT" :review="$review"
                       submit="Enregistrer les modifications"/>
    </x-form.card>
</x-layout.app>
