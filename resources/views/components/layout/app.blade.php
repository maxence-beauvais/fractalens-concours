{{--
    Main layout of the application: navigation bar, flash messages,
    page content and footer.
    Usage: <x-layout.app title="Page title"> ... </x-layout.app>
--}}

@props(['title' => null])
<x-layout.base :title="$title" body-class="bg-stone-50">
    <x-layout.navbar/>

    <main class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grow animate-fade-in">
        <x-flash-message/>

        {{ $slot }}
    </main>

    <x-layout.footer/>
</x-layout.base>
