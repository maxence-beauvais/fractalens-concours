{{--
    Labelled multi-line text field, displaying its validation error if any.
    Usage: <x-form.textarea name="description" label="Description" rows="5"/>
--}}
@props(['name', 'label', 'value' => null, 'bag' => 'default', 'help' => null])
@php
    $id = $attributes->get('id', $bag.'-'.$name);
    $message = $errors->getBag($bag)->first($name);
@endphp
<x-form.field :id="$id" :name="$name" :label="$label" :bag="$bag" :help="$help">
    <textarea id="{{ $id }}" name="{{ $name }}"
              @if ($message) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border px-3 py-2 text-sm transition duration-200 focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-amber-500 focus:ring-amber-200' => ! $message,
            'border-red-500 focus:ring-red-200' => $message,
        ]) }}>{{ old($name, $value) }}</textarea>
</x-form.field>
