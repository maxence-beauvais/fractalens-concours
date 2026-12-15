{{--
    Navigation bar of the main layout. Its links depend on whether the user
    is authenticated. On small screens, the links are folded into a menu.
--}}
<header class="sticky top-0 z-40 bg-fractal animate-gradient shadow-lg shadow-orange-900/15" x-data="{ open: false }">
    <nav class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <x-layout.logo class="text-white"/>

        <button type="button" class="sm:hidden text-white text-xl transition-transform duration-300"
                :class="open && 'rotate-90'" @click="open = ! open"
                :aria-expanded="open" aria-label="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="hidden sm:flex items-center gap-2">
            <x-layout.nav-links/>
        </div>
    </nav>

    <div class="sm:hidden px-4 pb-4 flex flex-col gap-1" x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2">
        <x-layout.nav-links/>
    </div>
</header>
