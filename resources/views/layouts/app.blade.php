<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <link rel="icon" type="image/png" href="{{ asset('images/StackWise_Logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
        <body class="app-canvas font-sans text-slate-100 antialiased">
        <div class="relative isolate min-h-screen">

            <x-layout.navbar />

            @isset($header)
                <div class="border-b border-slate-700 bg-slate-900/70">
                    <div class="mx-auto max-w-7xl px-4 py-6 text-white sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <main class="relative pb-16 pt-2 sm:pb-20">
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot }}
                @endif
            </main>
        </div>
    </body>
</html>
