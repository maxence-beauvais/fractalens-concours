<?php
{{-- Application name, linking to the home page. --}}
<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'flex items-center gap-2 text-xl font-semibold tracking-tight']) }}>
    <i class="fa-solid fa-snowflake"></i>
    Fractalens Concours
</a>
