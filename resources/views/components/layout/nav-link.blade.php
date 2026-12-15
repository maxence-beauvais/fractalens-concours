{{--
    Link of the navigation bar, highlighted when it targets the current route.
    Usage: <x-layout.nav-link route="home" icon="fa-house">Accueil</x-layout.nav-link>
--}}
@props(['route', 'icon' => null])

<a href="{{ route($route) }}"
   @if (request()->routeIs($route)) aria-current="page" @endif
    {{ $attributes->class([
        'flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium transition duration-200',
        'bg-white/20 text-white ring-1 ring-white/30' => request()->routeIs($route),
        'text-amber-50 hover:bg-white/15 hover:-translate-y-0.5' => ! request()->routeIs($route),
    ]) }}>
    @if ($icon)
        <i class="fa-solid {{ $icon }}"></i>
    @endif
    {{ $slot }}
</a>
