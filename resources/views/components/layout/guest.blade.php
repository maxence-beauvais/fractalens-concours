<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Fractalens Concours' }}</title>

    @fonts

    <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="min-h-screen bg-linear-to-b from-amber-600 to-amber-300 antialiased">
<header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center text-white justify-between">
            <nav class="flex items-center justify-end gap-4">
            <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight">
                <i class="fa-solid fa-house"></i>
                Fractalens Concours
            </a>
            </nav>
        </div>
</header>
<div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
  {{ $slot }}
</div>

@if (Route::has('login'))
    <div class="h-14.5 hidden lg:block"></div>
@endif
</body>
</html>
