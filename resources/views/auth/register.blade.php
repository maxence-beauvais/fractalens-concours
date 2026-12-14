<x-layout.guest title="Inscription">
    <x-form.card title="Inscription" class="mx-auto max-w-md">
        <x-slot:subtitle>
            Déjà inscrit ?
            <a class="font-medium text-amber-700 hover:underline" href="{{ route('login') }}">Connectez-vous ici</a>
        </x-slot:subtitle>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <x-form.input name="name" label="Nom" required autofocus autocomplete="name"/>
            <x-form.input name="email" type="email" label="Adresse e-mail" required autocomplete="username"/>
            <x-form.input name="password" type="password" label="Mot de passe" required autocomplete="new-password"/>
            <x-form.input name="password_confirmation" type="password" label="Confirmation du mot de passe" required autocomplete="new-password"/>

            <x-form.button icon="fa-user-plus">Créer mon compte</x-form.button>
        </form>
    </x-form.card>
</x-layout.guest>
