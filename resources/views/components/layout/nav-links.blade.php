<?php
{{-- Links of the navigation bar (shared by the desktop and mobile menus). --}}
<x-layout.nav-link route="home" icon="fa-house">Accueil</x-layout.nav-link>

@auth
    @if (Route::has('profile.show'))
        <x-layout.nav-link route="profile.show" icon="fa-user">
            {{ auth()->user()->name }}
        </x-layout.nav-link>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium text-amber-50 hover:bg-amber-500 transition">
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
