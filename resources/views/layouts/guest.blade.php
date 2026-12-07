<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/StackWise_Logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
        <body class="app-canvas font-sans text-slate-100 antialiased">
        <div class="relative isolate min-h-screen overflow-x-hidden">

            <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6 sm:py-12">
                <div
                    class="ui-card sw-float sw-card-interactive w-full max-w-md sm:p-8"
                >
                    <a
                        href="{{ route('home') }}"
                        class="group mx-auto mb-8 flex w-fit justify-center"
                    >
                        <span class="sw-icon-tile h-24 w-24 border-transparent bg-transparent">
                            <x-application-logo class="sw-icon-float h-24 w-24" />
                        </span>
                    </a>

                    {{ $slot }}
                </div>

                <p class="mt-8 max-w-md text-center text-xs text-slate-500">
                    <a
                        href="{{ route('home') }}"
                        class="text-slate-400 underline-offset-4 transition hover:text-emerald-300 hover:underline"
                    >
                        {{ __('Back to StackWise home') }}
                    </a>
                </p>
            </div>
        </div>
    </body>
</html>
