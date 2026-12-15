{{-- Footer shared by all the layouts. --}}
<footer {{ $attributes->merge(['class' => 'relative bg-stone-950 text-stone-400 text-sm before:absolute before:inset-x-0 before:top-0 before:h-px before:bg-linear-to-r before:from-transparent before:via-orange-500 before:to-transparent']) }}>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row gap-2 items-center justify-between">
        <p>&copy; {{ date('Y') }} Fractalens Concours - IUT de Lens</p>
        <p>SAÉ S3.A.01 - Concours d'images fractales</p>
    </div>
</footer>
