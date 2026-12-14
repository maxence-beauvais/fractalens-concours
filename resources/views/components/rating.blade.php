{{--
    Displays an average rating out of 5 with stars, or a mention
    if the image has not been rated yet.
    Usage: <x-rating :value="4.2"/>
--}}
@props(['value' => null, 'max' => 5])
<div {{ $attributes->merge(['class' => 'flex items-center gap-1 text-sm']) }}>
    @if ($value === null)
        <span class="text-stone-400 italic">Pas encore noté</span>
    @else
        <span class="text-amber-500" aria-hidden="true">
            @for ($star = 1; $star <= $max; $star++)
                @if ($value >= $star)
                    <i class="fa-solid fa-star"></i>
                @elseif ($value >= $star - 0.5)
                    <i class="fa-solid fa-star-half-stroke"></i>
                @else
                    <i class="fa-regular fa-star"></i>
                @endif
            @endfor
        </span>
        <span class="text-stone-600">{{ number_format($value, 1, ',') }} / {{ $max }}</span>
    @endif
</div>
