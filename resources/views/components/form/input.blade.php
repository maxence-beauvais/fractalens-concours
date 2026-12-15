{{--
    Labelled form field, displaying its validation error if any.
    The previous value is restored after a failed validation.
    Usage: <x-form.input name="email" type="email" label="Adresse e-mail" :value="$user->email"/>
    Use "bag" when the errors are stored in a named error bag (e.g. Fortify's "updatePassword").
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'bag' => 'default', 'help' => null])
<x-form.field :id="$attributes->get('id', $bag.'-'.$name)" :name="$name" :label="$label" :bag="$bag" :help="$help">
    <input id="{{ $attributes->get('id', $bag.'-'.$name) }}" name="{{ $name }}" type="{{ $type }}"
           @if (! in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endif
           @if ($errors->getBag($bag)->first($name)) aria-invalid="true" aria-describedby="{{ $attributes->get('id', $bag.'-'.$name) }}-error" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border px-3 py-2 text-sm transition duration-200 focus:outline-none focus:ring-2',
            'file:mr-3 file:rounded-md file:border-0 file:bg-amber-100 file:px-3 file:py-1 file:text-amber-800' => $type === 'file',
            'border-gray-300 focus:border-amber-500 focus:ring-amber-200' => ! $errors->getBag($bag)->first($name),
            'border-red-500 focus:ring-red-200' => $errors->getBag($bag)->first($name),
        ]) }}>
</x-form.field>
