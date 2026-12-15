<x-layout.app :title="$isOwnProfile ? 'Mon profil' : 'Profil de '.$user->name">
    <h1 class="text-3xl font-bold text-stone-900 mb-8">
        {{ $isOwnProfile ? 'Mon profil' : 'Profil de '.$user->name }}
        @if ($user->isAdmin())
            <span class="ml-2 align-middle rounded-full bg-amber-100 px-3 py-1 text-sm font-medium text-amber-800">
                <i class="fa-solid fa-shield-halved"></i> Administrateur
            </span>
        @endif
    </h1>

    <div class="grid gap-8 lg:grid-cols-2">
        {{-- Personal information --}}
        <x-form.card title="Informations personnelles">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <x-form.input name="name" label="Nom" :value="$user->name" bag="updateProfileInformation"
                              required autocomplete="name"/>
                <x-form.input name="email" type="email" label="Adresse e-mail" :value="$user->email"
                              bag="updateProfileInformation" required autocomplete="email"/>

                <x-form.button icon="fa-floppy-disk">Enregistrer</x-form.button>
            </form>
        </x-form.card>

        {{-- Password: a user can only change their own password (Fortify route) --}}
        @if ($isOwnProfile)
            <x-form.card title="Mot de passe">
                <form method="POST" action="{{ route('user-password.update') }}">
                    @csrf
                    @method('PUT')

                    <x-form.input name="current_password" type="password" label="Mot de passe actuel"
                                  bag="updatePassword" required autocomplete="current-password"/>
                    <x-form.input name="password" type="password" label="Nouveau mot de passe"
                                  bag="updatePassword" required autocomplete="new-password"/>
                    <x-form.input name="password_confirmation" type="password" label="Confirmation du nouveau mot de passe"
                                  bag="updatePassword" required autocomplete="new-password"/>

                    <x-form.button icon="fa-key">Modifier le mot de passe</x-form.button>
                </form>
            </x-form.card>
        @endif
    </div>

    {{-- Images of the user, with the submission of a new image (only on one's own profile) --}}
    <section class="mt-12">
        @if ($isOwnProfile)
            <div class="mb-4 flex justify-end">
                <a href="{{ route('images.create') }}"
                   class="shine inline-flex items-center gap-2 rounded-lg bg-fractal bg-left px-4 py-2.5 text-sm font-medium text-white shadow-md shadow-orange-500/20 transition-all duration-500 hover:bg-right hover:shadow-lg hover:-translate-y-0.5">
                    <i class="fa-solid fa-upload"></i> Soumettre une image
                </a>
            </div>
        @endif

        <x-image-list :images="$images"
                      :empty="$isOwnProfile ? 'Vous n\'avez pas encore soumis d\'image.' : 'Aucune image soumise.'"/>
    </section>

    {{-- Administration: links to the profiles of all the users --}}
    @if ($users)
        <section class="mt-12 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
            <h2 class="text-2xl font-semibold text-stone-900 mb-4">
                <i class="fa-solid fa-users-gear text-amber-600"></i> Gestion des utilisateurs
            </h2>
            <ul class="divide-y divide-stone-200">
                @foreach ($users as $other)
                    <li class="flex items-center justify-between py-2">
                        <span>{{ $other->name }} <span class="text-stone-500">({{ $other->email }})</span></span>
                        <a href="{{ route('users.edit', $other) }}" class="text-amber-700 hover:underline">
                            <i class="fa-solid fa-pen"></i> Modifier
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layout.app>
