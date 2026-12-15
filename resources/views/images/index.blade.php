<x-layout.app title="Catalogue">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 animate-fade-in-up">
        <div>
            <h1 class="text-3xl font-bold text-stone-900">
                <i class="fa-solid fa-images text-amber-600"></i> Catalogue
            </h1>
            <p class="mt-1 text-stone-500">
                {{ $images->total() }} {{ Str::plural('image', $images->total()) }}
                {{ $category ? 'dans la catégorie '.$category->label() : 'soumises au concours' }}.
            </p>
        </div>

        <x-category-filter :current="$category"/>
    </div>

    <x-image-list :images="$images" empty="Aucune image dans cette catégorie pour le moment."/>

    <div class="mt-8">
        {{ $images->links() }}
    </div>
</x-layout.app>
