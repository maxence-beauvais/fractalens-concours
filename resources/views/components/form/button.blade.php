{{--
    Submit button of a form.
    Usage: <x-form.button icon="fa-floppy-disk">Enregistrer</x-form.button>
--}}
@props(['icon' => null])
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'shine inline-flex w-full justify-center items-center gap-2 rounded-lg bg-fractal bg-left px-4 py-2.5 text-sm font-medium text-white shadow-md shadow-orange-500/20 transition-all duration-500 hover:bg-right hover:shadow-lg hover:shadow-orange-500/30 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-amber-300']) }}>
    @if ($icon)
        <i class="fa-solid {{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>
