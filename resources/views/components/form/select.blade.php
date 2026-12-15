{{--
    Labelled drop-down list, displaying its validation error if any.
    The options are given as an array value => label.
    Usage: <x-form.select name="category" label="Catégorie" :options="['julia' => 'Julia']"/>
--}}
@props(['name', 'label', 'options', 'value' => null, 'placeholder' => null, 'bag' => 'default', 'help' => null])
<x-form.field :id="$attributes->get('id', $bag.'-'.$name)" :name="$name" :label="$label" :bag="$bag" :help="$help">
    <select id="{{ $attributes->get('id', $bag.'-'.$name) }}" name="{{ $name }}"
            @if ($errors->getBag($bag)->first($name)) aria-invalid="true" aria-describedby="{{ $attributes->get('id', $bag.'-'.$name) }}-error" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border bg-white px-3 py-2 text-sm transition duration-200 focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-amber-500 focus:ring-amber-200' => ! $errors->getBag($bag)->first($name),
            'border-red-500 focus:ring-red-200' => $errors->getBag($bag)->first($name),
        ]) }}>
        @if ($placeholder)
            <option value="" disabled @selected((string) old($name, $value) === '')>{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</x-form.field>
