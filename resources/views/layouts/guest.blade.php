<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        {{-- Mixed Content hatalarını önleyen o sihirli satır --}}
        @if(!App::environment('local'))
            <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
        @endif

        <title>{{ config('app.name', 'Aslan Oba İlaç Dünyası') }}</title>
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDgwIDgwIj48ZyBmaWxsPSJub25lIj48cGF0aCBmaWxsPSIjMDU5NjY5IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00MCAyMnY0NGwyNi04VjMzLjg2N0w0Ny44NjQgMzh6IiBjbGlwLXJ1bGU9ImV2ZW5vZGQiLz48cGF0aCBmaWxsPSIjMDQ3ODU3IiBkPSJtNjYgMThsLTI2IDRsNy44NjQgMTZMNzIgMzIuNXoiLz48cGF0aCBmaWxsPSIjMGFhNDc1IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00MCAyMnY0NGwtMjYtOFYzMy44NjdMMzIuMTM2IDM4eiIgY2xpcC1ydWxlPSJldmVub2RkIi8+PHBhdGggZmlsbD0iIzA1OTY2OSIgZD0ibTE0IDE4bDI2IDRsLTcuODY0IDE2TDggMzIuNXoiLz48cGF0aCBmaWxsPSIjYTdmM2QwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Im0xNCAxOGwyNiA0bDI2LTRsLTI2LTR6IiBjbGlwLXJ1bGU9ImV2ZW5vZGQiLz48L2c+PC9zdmc+">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <!-- <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div> -->

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
