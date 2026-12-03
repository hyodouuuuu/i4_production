<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        
    <link rel="icon" type="image/png" href="{{ asset('images/logoi4.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logoi4.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @include('partials.asset-bundle')
        <style>
            @media (max-width: 991.98px) {
                .login-card { max-width: 92vw !important; min-width: 0 !important; }
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-100 dark:bg-gray-900">
        <div class="min-h-screen flex flex-col justify-center align-items-center px-4 py-6 sm:px-6 sm:py-10">
            <div class="mb-4 sm:mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center">
                    <x-application-logo class="h-16 sm:h-20 w-auto" />
                </a>
            </div>

            <div class="login-card w-100 px-4 sm:px-6 py-5 sm:py-6 bg-white dark:bg-gray-800 shadow-md overflow-hidden rounded-xl sm:rounded-2xl" style="max-width: 40vw; min-width: 360px; margin-left: auto; margin-right: auto;">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

