@props([
    'title' => null,
    'description' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' — '.config('app.name', 'Interactive Story') : config('app.name', 'Interactive Story') }}</title>

        @if ($description)
            <meta name="description" content="{{ $description }}">
        @endif

        @fonts

        @vite(['resources/css/essentials.css', 'resources/css/app.css', 'resources/js/app.js'])

        {{ $head ?? '' }}
    </head>
    <body {{ $attributes->merge(['class' => 'layout']) }}>
        {{ $slot }}
    </body>
</html>
