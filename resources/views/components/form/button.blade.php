{{--
    Submit button of a form.
    Usage: <x-form.button icon="fa-floppy-disk">Enregistrer</x-form.button>
--}}
@props(['icon' => null])
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex w-full justify-center items-center gap-2 rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-300']) }}>
    @if ($icon)
        <i class="fa-solid {{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>
