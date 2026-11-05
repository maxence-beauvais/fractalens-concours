<x-layout.guest>

<x-slot name="title">Inscription</x-slot>
    <div class="mx-auto max-w-xl">

        <div
            class="mt-7 bg-white border border-gray-200 rounded-xl shadow-2xs dark:bg-neutral-900 dark:border-neutral-700">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Inscription</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
                        Déjà inscrit ?
                        <a class="text-blue-600 decoration-2 hover:underline focus:outline-hidden focus:underline font-medium dark:text-blue-500"
                           href="{{route('login')}}">
                            connectez-vous ici
                        </a>
                    </p>
                </div>


                <!-- Form -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <p>Créez un compte pour accéder à votre tableau de bord</p>
                </form>
                <!-- End Form -->
            </div>
        </div>
    </div>
</x-layout.guest>
