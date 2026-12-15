{{--
    Layout of the authentication pages (login, register): a dark background with
    moving orange glows (the colours of the logo), a simple header with a link
    to the home page, and the centered content.
    Usage: <x-layout.guest title="Page title"> ... </x-layout.guest>
--}}
@props(['title' => null])
<x-layout.base :title="$title" body-class="bg-fractal-dark animate-gradient">
    <header class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center">
        <x-layout.logo class="text-white"/>
    </header>

    <main class="w-full px-4 py-8 grow">
        <x-flash-message/>

        {{ $slot }}
    </main>

    <x-layout.footer class="bg-transparent text-stone-300 before:hidden"/>
</x-layout.base>
