<x-layout.app :title="$image->title">
    <article class="grid gap-8 lg:grid-cols-5">
        <img src="{{ $image->largeUrl() }}" alt="{{ $image->title }}"
             class="w-full h-auto rounded-xl bg-stone-200 shadow-xl shadow-stone-900/10 lg:col-span-3 animate-zoom-in">

        <div class="lg:col-span-2 animate-fade-in-up [animation-delay:150ms]">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-bold text-stone-900">{{ $image->title }}</h1>
                <x-category-badge :category="$image->category"/>
            </div>
            <p class="mt-1 text-stone-500">
                par {{ $image->author->name }},
                <time datetime="{{ $image->created_at->toDateString() }}">le {{ $image->created_at->isoFormat('LL') }}</time>
            </p>
            <x-rating :value="$image->average_rating" class="mt-3"/>

            <p class="mt-6 whitespace-pre-line text-stone-700">{{ $image->description }}</p>

            <dl class="mt-6 space-y-4 rounded-xl bg-white p-5 text-sm shadow-sm ring-1 ring-stone-200">
                <div>
                    <dt class="font-medium text-stone-900">Dimension</dt>
                    <dd class="text-stone-600">{{ $image->dimension() }} pixels</dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-900">Ligne de commande</dt>
                    <dd><pre class="mt-1 overflow-x-auto whitespace-pre-wrap break-all rounded-lg bg-stone-900 p-3 font-mono text-xs text-amber-100">{{ $image->command_line }}</pre></dd>
                </div>
            </dl>
        </div>
    </article>

    <x-image-reviews :image="$image" :reviews="$reviews" class="mt-12"/>
</x-layout.app>
