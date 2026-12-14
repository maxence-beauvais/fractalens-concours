<x-layout.app title="Accueil">
    {{-- Contest presentation --}}
    <section class="grid gap-8 lg:grid-cols-2 items-center">
        <div>
            <h1 class="text-3xl font-bold text-stone-900 mb-4">Concours d'images fractales</h1>
            <p class="text-lg mb-4">
                Bienvenue sur le concours FractaLens ! Générez vos plus belles fractales avec la
                bibliothèque FractaLens, partagez-les avec les autres participant·e·s et votez pour
                vos images préférées.
            </p>

            @guest
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="rounded-md bg-amber-600 px-4 py-2 font-medium text-white hover:bg-amber-700">
                        <i class="fa-solid fa-user-plus"></i> Participer au concours
                    </a>
                    <a href="{{ route('login') }}" class="rounded-md px-4 py-2 font-medium text-amber-700 ring-1 ring-amber-600 hover:bg-amber-50">
                        J'ai déjà un compte
                    </a>
                </div>
            @endguest

            @auth
                <p class="text-lg">
                    Bonjour <strong>{{ auth()->user()->name }}</strong> !
                    @if (Route::has('profile.show'))
                        Retrouvez vos informations sur
                        <a href="{{ route('profile.show') }}" class="text-amber-700 underline">votre profil</a>
                        et vos images <a href="#mes-images" class="text-amber-700 underline">plus bas</a>.
                    @endif
                </p>
            @endauth
        </div>

        <img src="{{ Vite::asset('resources/images/fractalens-concours.png') }}" alt="Fractale FractaLens"
             class="w-full h-auto rounded-xl shadow">
    </section>

    {{-- Contest rules --}}
    <section class="mt-12 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <h2 class="text-2xl font-semibold text-stone-900 mb-4">
            <i class="fa-solid fa-scale-balanced text-amber-600"></i> Règles de participation
        </h2>
        <ol class="list-decimal space-y-2 pl-6">
            <li>Créez un compte pour participer : la consultation des images reste ouverte à tous.</li>
            <li>Chaque image doit être générée avec la bibliothèque FractaLens ; indiquez la ligne de commande utilisée.</li>
            <li>Chaque image appartient à une catégorie : <em>Julia</em>, <em>Mandelbrot</em> ou <em>Libre</em>.</li>
            <li>Vous pouvez donner un avis (un texte et une note) sur les images des autres participant·e·s, mais pas sur les vôtres.</li>
            <li>Un seul avis par image : vous pourrez le modifier ou le supprimer par la suite.</li>
            <li>Le classement final est établi selon la note moyenne des images.</li>
        </ol>
    </section>

    {{-- Random selection of submitted images --}}
    <section class="mt-12">
        <h2 class="text-2xl font-semibold text-stone-900 mb-6">
            <i class="fa-solid fa-shuffle text-amber-600"></i> Quelques images du concours
        </h2>
        <x-image-list :images="$randomImages" empty="Aucune image n'a encore été soumise."/>
    </section>

    {{-- Images of the authenticated user --}}
    @auth
        <section id="mes-images" class="mt-12">
            <h2 class="text-2xl font-semibold text-stone-900 mb-6">
                <i class="fa-solid fa-images text-amber-600"></i> Mes images
            </h2>
            <x-image-list :images="$myImages" empty="Vous n'avez pas encore soumis d'image."/>
        </section>
    @endauth
</x-layout.app>
