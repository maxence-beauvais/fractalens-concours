<?php
{{--
    Navigation bar of the main layout. Its links depend on whether the user
    is authenticated. On small screens, the links are folded into a menu.
--}}
<header class="bg-amber-600 shadow" x-data="{ open: false }">
    <nav class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <x-layout.logo class="text-white"/>

        <button type="button" class="sm:hidden text-white text-xl" @click="open = ! open"
                :aria-expanded="open" aria-label="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="hidden sm:flex items-center gap-2">
            <x-layout.nav-links/>
        </div>
    </nav>

    <div class="sm:hidden px-4 pb-4 flex flex-col gap-1" x-show="open" x-cloak>
        <x-layout.nav-links/>
    </div>
</header>
