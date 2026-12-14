{{--
    Wrapper of a form field: label, field (given in the slot) and validation error.
    Used by the other form components, so that they share the same layout.
    Usage: <x-form.field id="title" name="title" label="Titre"> <input ...> </x-form.field>
--}}
@props(['id', 'name', 'label', 'bag' => 'default', 'help' => null])
@php($message = $errors->getBag($bag)->first($name))
<div {{ $attributes->merge(['class' => 'mb-4']) }}>
    <label for="{{ $id }}" class="block mb-1 text-sm font-medium text-gray-700">{{ $label }}</label>
    {{ $slot }}
    @if ($help)
        <p id="{{ $id }}-help" class="mt-1 text-xs text-gray-500">{{ $help }}</p>
    @endif
    @if ($message)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @endif
</div>
