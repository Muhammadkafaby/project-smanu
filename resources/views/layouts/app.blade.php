<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        {{-- Vite untuk CSS & JS --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body class="font-sans antialiased">
        <div 
            x-data="{ sidebarOpen: window.innerWidth >= 1024 }" 
            @resize.window="sidebarOpen = window.innerWidth >= 1024" 
            class="flex h-screen bg-gray-100"
        >
            {{-- Sidebar --}}
            <aside 
                class="fixed inset-y-0 left-0 z-30 w-72 bg-white shadow-lg transform transition-transform duration-300 ease-in-out lg:static lg:translate-x-0"
                :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
            >
                @include('layouts.navigation')
            </aside>

            {{-- Overlay untuk mobile --}}
            <div 
                x-show="sidebarOpen" 
                x-transition.opacity.duration.300 
                class="fixed inset-0 z-20 bg-black opacity-50 lg:hidden" 
                @click="sidebarOpen = false"
            ></div>

            {{-- Konten utama --}}
            <div class="flex-1 flex flex-col overflow-hidden">
                <header class="flex justify-between items-center h-16 px-6 bg-white border-b border-gray-200">
                    <div class="flex items-center">
                        {{-- Tombol hamburger untuk mobile --}}
                        <button 
                            @click.stop="sidebarOpen = !sidebarOpen" 
                            class="text-gray-500 focus:outline-none lg:hidden"
                        >
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 6h16M4 12h16M4 18h16" 
                                    stroke="currentColor" 
                                    stroke-width="2" 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round"
                                ></path>
                            </svg>
                        </button>
                        @if (isset($header))
                            <div class="ml-4 hidden lg:block">
                                {{ $header }}
                            </div>
                        @endif
                    </div>
                </header>

                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                    <div class="p-6">
                        @if (isset($header))
                            <div class="mb-4 lg:hidden">
                                {{ $header }}
                            </div>
                        @endif
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        {{-- Script tambahan --}}
        @stack('scripts')
    </body>
</html>
