<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Корочки.есть') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 font-sans text-gray-900">
        <div class="mx-auto mt-10 w-full max-w-md px-4">
            <div class="mb-4 text-center text-xl font-bold">Корочки.есть</div>
            <div class="border bg-white p-5">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
