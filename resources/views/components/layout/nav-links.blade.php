{{-- Links of the navigation bar (shared by the desktop and mobile menus). --}}
<x-layout.nav-link route="home" icon="fa-house">Accueil</x-layout.nav-link>
<x-layout.nav-link route="images.index" icon="fa-images">Catalogue</x-layout.nav-link>
<x-layout.nav-link route="ranking" icon="fa-trophy">Classement</x-layout.nav-link>

@auth
    @if (Route::has('profile.show'))
        <x-layout.nav-link route="profile.show" icon="fa-user">
            {{ auth()->user()->name }}
        </x-layout.nav-link>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium text-amber-50 transition duration-200 hover:bg-white/15 hover:-translate-y-0.5">
            <i class="fa-solid fa-right-from-bracket"></i>
            Déconnexion
        </button>
    </form>
@else
    <x-layout.nav-link route="login" icon="fa-right-to-bracket">Connexion</x-layout.nav-link>

    @if (Route::has('register'))
        <x-layout.nav-link route="register" icon="fa-user-plus">Inscription</x-layout.nav-link>
    @endif
@endauth
