<x-layout.guest title="Connexion">
    <x-form.card title="Connexion" class="mx-auto max-w-md">
        <x-slot:subtitle>
            Pas encore inscrit ?
            <a class="font-medium text-amber-700 hover:underline" href="{{ route('register') }}">Inscrivez-vous ici</a>
        </x-slot:subtitle>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <x-form.input name="email" type="email" label="Adresse e-mail" required autofocus autocomplete="username"/>
            <x-form.input name="password" type="password" label="Mot de passe" required autocomplete="current-password"/>

            <label class="mb-6 flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-amber-600" @checked(old('remember'))>
                Se souvenir de moi
            </label>

            <x-form.button icon="fa-right-to-bracket">Se connecter</x-form.button>
        </form>
    </x-form.card>
</x-layout.guest>
