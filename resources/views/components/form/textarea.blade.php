{{--
    Labelled multi-line text field, displaying its validation error if any.
    Usage: <x-form.textarea name="description" label="Description" rows="5"/>
--}}
@props(['name', 'label', 'value' => null, 'bag' => 'default', 'help' => null])
<x-form.field :id="$attributes->get('id', $bag.'-'.$name)" :name="$name" :label="$label" :bag="$bag" :help="$help">
    <textarea id="{{ $attributes->get('id', $bag.'-'.$name) }}" name="{{ $name }}"
              @if ($errors->getBag($bag)->first($name)) aria-invalid="true" aria-describedby="{{ $attributes->get('id', $bag.'-'.$name) }}-error" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border px-3 py-2 text-sm transition duration-200 focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-amber-500 focus:ring-amber-200' => ! $errors->getBag($bag)->first($name),
            'border-red-500 focus:ring-red-200' => $errors->getBag($bag)->first($name),
        ]) }}>{{ old($name, $value) }}</textarea>
</x-form.field>
