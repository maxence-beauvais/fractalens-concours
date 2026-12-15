{{--
    White card wrapping a form, with a title and an optional subtitle.
    Usage: <x-form.card title="Connexion"> <x-slot:subtitle>...</x-slot:subtitle> ... </x-form.card>
--}}
@props(['title'])
<div {{ $attributes->merge(['class' => 'rounded-xl border border-gray-200 bg-white/95 text-gray-800 shadow-sm backdrop-blur animate-fade-in-up']) }}>
    <div class="p-4 sm:p-7">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">{{ $title }}</h1>
            @isset($subtitle)
                <p class="mt-2 text-sm text-gray-600">{{ $subtitle }}</p>
            @endisset
        </div>

        {{ $slot }}
    </div>
</div>
