
{{--
    Link of the navigation bar, highlighted when it targets the current route.
    Usage: <x-layout.nav-link route="home" icon="fa-house">Accueil</x-layout.nav-link>
--}}
@props(['route', 'icon' => null])
@php($active = request()->routeIs($route))
<a href="{{ route($route) }}"
   @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium transition',
        'bg-amber-700 text-white' => $active,
        'text-amber-50 hover:bg-amber-500' => ! $active,
    ]) }}>
    @if ($icon)
        <i class="fa-solid {{ $icon }}"></i>
    @endif
    {{ $slot }}
</a>
