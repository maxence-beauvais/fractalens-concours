{{--
    Labelled form field, displaying its validation error if any.
    The previous value is restored after a failed validation.
    Usage: <x-form.input name="email" type="email" label="Adresse e-mail" :value="$user->email"/>
    Use "bag" when the errors are stored in a named error bag (e.g. Fortify's "updatePassword").
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'bag' => 'default'])
@php
    $id = $attributes->get('id', $bag.'-'.$name);
    $message = $errors->getBag($bag)->first($name);
@endphp
<div class="mb-4">
    <label for="{{ $id }}" class="block mb-1 text-sm font-medium text-gray-700">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
           @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
           @if ($message) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-amber-500 focus:ring-amber-200' => ! $message,
            'border-red-500 focus:ring-red-200' => $message,
        ]) }}>
    @if ($message)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @endif
</div>
