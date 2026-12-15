{{--
    Form used to give a review on an image, or to update an existing review.
    Usage: <x-review-form :action="route('reviews.store', $image)"/>
           <x-review-form :action="route('reviews.update', $review)" method="PUT" :review="$review"/>
--}}
@props(['action', 'method' => 'POST', 'review' => null, 'submit' => 'Publier mon avis'])
@php
    $ratings = [
        5 => '5 / 5 - Excellent',
        4.5 => '4,5 / 5 - Excellent',
        4 => '4 / 5 - Très bien',
        3.5 => '3,5 / 5 - Très bien',
        3 => '3 / 5 - Bien',
        2.5 => '2,5 / 5 - Bien',
        2 => '2 / 5 - Moyen',
        1.5 => '1,5 / 5 - Moyen',
        1 => '1 / 5 - Décevant',
        0.5 => '0,5 / 5 - Décevant'
    ];
@endphp
<form method="POST" action="{{ $action }}" {{ $attributes }}>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-form.select name="rating" label="Note" :options="$ratings" :value="$review?->rating"
                   placeholder="Choisir une note…" required/>
    <x-form.textarea name="content" label="Votre avis" :value="$review?->content" rows="4" required maxlength="2000"/>

    <x-form.button icon="fa-paper-plane">{{ $submit }}</x-form.button>
</form>
