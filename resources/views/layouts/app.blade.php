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

<body class="font-sans antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-indigo-50">

        {{-- Desktop Sidebar --}}
        @include('layouts.sidebar')

        {{-- Mobile Sidebar (overlay) --}}
        <div class="md:hidden">
            <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-black/40 z-40"
                @click="sidebarOpen = false">
            </div>

            <div x-show="sidebarOpen" x-transition class="fixed inset-y-0 left-0 w-72 bg-white border-r z-50">
                <div class="h-16 flex items-center justify-between px-6 border-b">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div
                            class="h-10 w-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center font-bold">
                            MB
                        </div>
                        <div class="leading-tight">
                            <div class="font-semibold text-gray-900">Moys Bouquet</div>
                            <div class="text-xs text-gray-500">Dashboard</div>
                        </div>
                    </a>

                    <button @click="sidebarOpen = false" class="p-2 rounded-lg hover:bg-gray-100">
                        ✕
                    </button>
                </div>

                <div class="h-[calc(100vh-4rem)] overflow-y-auto">
                    @include('layouts.sidebar-mobile')
                </div>
            </div>
        </div>

        {{-- ✅ HEADER: tidak menutupi logo sidebar (desktop), full width di mobile --}}
        <header class="fixed top-0 inset-x-0 z-50 border-b bg-white/70 backdrop-blur md:left-72">
            <div class="h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button class="md:hidden p-2 rounded-lg hover:bg-gray-100" @click="sidebarOpen = true">
                        ☰
                    </button>

                    <div>
                        <div class="text-xs text-gray-500">Welcome back,</div>
                        <div class="font-semibold text-gray-900">
                            {{ $header ?? '' }}
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span
                        class="hidden sm:inline-flex text-xs font-semibold px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                        {{ (auth()->user()->role ?? 'customer') === 'owner' ? 'Owner' : 'Customer' }}
                    </span>

                    <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        Profil
                    </a>
                </div>
            </div>
        </header>


        {{-- ✅ KONTEN: geser sesuai sidebar di desktop --}}
        <div class="md:pl-72 pt-16">
            <main class="py-6">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>

    </div>
</body>

</html>
