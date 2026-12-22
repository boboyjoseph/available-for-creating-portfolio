<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen items-center justify-center bg-[#f4f1ea] px-4 py-10 sm:px-6">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-6 flex justify-center text-xl font-bold text-[#17211b] no-underline">
                    Portfolio Studio
                </a>
                <div class="rounded-lg border border-[#17211b]/10 bg-[#fffef9] px-5 py-6 shadow-[0_16px_50px_rgba(23,33,27,0.08)] sm:px-8 sm:py-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
