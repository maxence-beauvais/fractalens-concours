<x-layout.app title="Classement">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 animate-fade-in-up">
        <div>
            <h1 class="text-3xl font-bold text-stone-900">
                <i class="fa-solid fa-trophy text-amber-600"></i> Classement
            </h1>
            <p class="mt-1 text-stone-500">
                Les images les mieux notées{{ $category ? ' dans la catégorie '.$category->label() : '' }},
                selon la moyenne des notes de leurs avis.
            </p>
        </div>

        <x-category-filter :current="$category"/>
    </div>

    @if ($images->isEmpty())
        <p class="rounded-lg bg-white p-6 text-center text-stone-500 ring-1 ring-stone-200">
            Aucune image notée pour le moment.
        </p>
    @else
        <ol class="stagger space-y-3">
            @foreach ($images as $image)
                <li>
                    <a href="{{ route('images.show', $image) }}"
                       class="spotlight group flex items-center gap-4 rounded-xl bg-white p-3 shadow-sm ring-1 ring-stone-200 transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:ring-2 hover:ring-orange-400 focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <span @class([
                            'flex size-10 shrink-0 items-center justify-center rounded-full text-lg font-bold',
                            'bg-fractal text-white shadow-md shadow-orange-500/30' => $loop->first,
                            'bg-amber-100 text-amber-800' => ! $loop->first && $loop->iteration <= 3,
                            'bg-stone-100 text-stone-600' => $loop->iteration > 3,
                        ])>{{ $loop->iteration }}</span>

                        <img src="{{ $image->thumbnailUrl() }}" alt="{{ $image->title }}"
                             class="h-16 w-20 shrink-0 rounded-lg bg-stone-200 object-cover" loading="lazy">

                        <div class="min-w-0 grow">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="truncate font-semibold text-stone-900 group-hover:text-amber-700">{{ $image->title }}</h2>
                                <x-category-badge :category="$image->category"/>
                            </div>
                            <p class="text-sm text-stone-500">par {{ $image->author->name }}</p>
                        </div>

                        <div class="shrink-0 text-right">
                            <x-rating :value="$image->average_rating" class="justify-end"/>
                            <p class="text-xs text-stone-500">
                                {{ $image->reviews_count }} avis
                            </p>
                        </div>
                    </a>
                </li>
            @endforeach
        </ol>
    @endif
</x-layout.app>
