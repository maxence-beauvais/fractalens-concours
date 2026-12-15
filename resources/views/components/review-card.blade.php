{{--
    Review given on an image: author, publication date, rating and text,
    with the buttons to update or delete it when the user is allowed to (ReviewPolicy).
    Usage: <x-review-card :review="$review"/>
--}}
@props(['review'])
<article {{ $attributes->merge(['class' => 'rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200 transition duration-300 hover:shadow-md hover:ring-amber-300']) }}>
    <header class="flex flex-wrap items-center justify-between gap-2">
        <p class="text-stone-900">
            <strong>{{ $review->author->name }}</strong>
            <span class="text-sm text-stone-500">
                le <time datetime="{{ $review->created_at->toIso8601String() }}">{{ $review->created_at->isoFormat('LL') }}</time>
            </span>
        </p>
        <x-rating :value="$review->rating"/>
    </header>

    <p class="mt-3 whitespace-pre-line text-stone-700">{{ $review->content }}</p>

    @canany(['update', 'delete'], $review)
        <footer class="mt-4 flex gap-4 text-sm">
            @can('update', $review)
                <a href="{{ route('reviews.edit', $review) }}" class="text-amber-700 hover:underline">
                    <i class="fa-solid fa-pen"></i> Modifier
                </a>
            @endcan
            @can('delete', $review)
                <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                      onsubmit="return confirm('Supprimer cet avis ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-700 hover:underline">
                        <i class="fa-solid fa-trash"></i> Supprimer
                    </button>
                </form>
            @endcan
        </footer>
    @endcanany
</article>
