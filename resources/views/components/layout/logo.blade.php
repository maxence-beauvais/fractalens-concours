{{-- Logo and name of the contest, linking to the home page. --}}
<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group flex items-center gap-3 text-xl tracking-tight']) }}>
    <img src="{{ Vite::asset('resources/images/logo.png') }}" alt=""
         class="h-11 w-11 shrink-0 rounded-xl object-cover shadow-md shadow-stone-950/30 ring-1 ring-white/30 transition duration-500 ease-out group-hover:scale-110 group-hover:-rotate-6 group-hover:shadow-[0_0_18px_rgb(251_191_36/0.7)]">
    <span class="whitespace-nowrap">
        <span class="font-bold">Fractalens</span>
        <span class="font-light opacity-80 max-md:hidden">Concours</span>
    </span>
</a>
