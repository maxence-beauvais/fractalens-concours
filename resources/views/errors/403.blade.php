<x-layout.app title="Accès refusé">
    <div class="mx-auto max-w-lg rounded-xl bg-white p-8 text-center shadow-sm ring-1 ring-stone-200">
        <i class="fa-solid fa-lock text-5xl text-amber-600"></i>
        <h1 class="mt-4 text-2xl font-bold text-stone-900">Accès refusé</h1>
        <p class="mt-2 text-stone-600">Vous n'êtes pas autorisé·e à effectuer cette action.</p>
        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-md bg-amber-600 px-4 py-2 font-medium text-white hover:bg-amber-700">
            Retour à l'accueil
        </a>
    </div>
</x-layout.app>
