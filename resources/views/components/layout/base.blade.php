{{--
    Base HTML skeleton shared by every page of the application
    (head, fonts, assets). The other layouts are built on top of it.
--}}
@props(['title' => null, 'bodyClass' => ''])
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ? $title.' - ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ Vite::asset('resources/images/logo.png') }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col antialiased text-gray-800 {{ $bodyClass }}">
{{ $slot }}
</body>
</html>
