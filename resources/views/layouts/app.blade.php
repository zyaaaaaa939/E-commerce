{{-- resources/views/layouts/app.blade.php --}}
{{-- Update layout utama supaya pake sidebar --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TokoKu') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-900 dark:bg-gray-900">
    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        @include('layouts.navigation')

        {{-- Main content area (offset by sidebar width) --}}
        <div class="flex-1 flex flex-col min-h-screen sm:ml-64">

            {{-- Top bar --}}
            <header class="sticky top-0 z-30 flex items-center justify-between h-16 px-6
                           bg-gray-900/90 backdrop-blur-sm border-b border-gray-800">

                {{-- Mobile hamburger --}}
                <button @click="$dispatch('sidebar-open')"
                        class="sm:hidden text-gray-400 hover:text-gray-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Page heading slot --}}
                <div class="hidden sm:block">
                    @isset($header)
                        <h1 class="text-base font-semibold text-gray-100">{{ $header }}</h1>
                    @endisset
                </div>

                {{-- Right side: notification + avatar --}}
                <div class="flex items-center gap-3 ml-auto">
                    {{-- Notification bell --}}
                    <div class="relative">
                        <button class="flex items-center justify-center w-9 h-9 rounded-xl
                                       bg-white/5 border border-white/8 text-gray-400
                                       hover:bg-white/10 hover:text-gray-200 transition-all duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 01-3.46 0"/>
                            </svg>
                        </button>
                        <span class="absolute -top-0.5 -right-0.5 w-2 h-2 bg-orange-500 rounded-full border-2 border-gray-900"></span>
                    </div>

                    {{-- Avatar --}}
                    <div class="flex items-center justify-center w-9 h-9 rounded-full
                                bg-gradient-to-br from-indigo-500 to-blue-600
                                text-white text-xs font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>

        </div>
    </div>
</body>
</html>