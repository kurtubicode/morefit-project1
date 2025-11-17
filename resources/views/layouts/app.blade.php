<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Morefit+') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex bg-gray-100 dark:bg-gray-900">

        <aside class="w-64 bg-gray-800 text-white flex flex-col justify-between">
            <div>
                <div class="p-4">
                    <a href="{{ route('dashboard') }}">
                        <h1 class="text-white text-2xl font-bold">Morefit+</h1>
                    </a>
                </div>

                <nav class="mt-4 p-4">
                    @auth
                        @if(Auth::user()->jabatan == 'kasir')
                            @include('layouts.partials.kasir-sidebar')
                        @elseif(Auth::user()->jabatan == 'manajer')
                            @include('layouts.partials.manajer-sidebar')
                        @elseif(Auth::user()->jabatan == 'pt')
                            @include('layouts.partials.pt-sidebar')
                        @else
                            @include('layouts.partials.pelanggan-sidebar')
                        @endif
                    @endauth
                </nav>
            </div>

            
        </aside>

        <div class="flex-1 flex flex-col">

            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-10">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">

                            <div class="flex items-center">
                                @if (isset($header))
                                    {{ $header }}
                                @endif
                            </div>

                            <div class="flex items-center ml-6">

                                <button
                                    class="p-2 rounded-full text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                                    <span class="sr-only">View notifications</span>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                    </svg>
                                </button>

                                <div class="ml-3 relative" x-data="{ open: false }">
                                    <div>
                                        <button @click="open = ! open"
                                            class="max-w-xs bg-white flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            <span class="sr-only">Open user menu</span>
                                            <div
                                                class="h-8 w-8 rounded-full bg-indigo-500 text-white flex items-center justify-center text-xs font-bold">
                                                {{ substr(Auth::user()->username, 0, 1) }}
                                            </div>
                                            <span
                                                class="ml-2 hidden sm:block text-gray-700">{{ Auth::user()->username }}</span>
                                            <svg class="ml-1 h-5 w-5 text-gray-400 hidden sm:block"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div x-show="open" @click.away="open = false"
                                        x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="transform opacity-0 scale-95"
                                        x-transition:enter-end="transform opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="transform opacity-100 scale-100"
                                        x-transition:leave-end="transform opacity-0 scale-95"
                                        class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none"
                                        style="display: none;">

                                        <a href="{{ route('profile.edit') }}"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            {{ __('Profile') }}
                                        </a>

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a href="{{ route('logout') }}"
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                {{ __('Log Out') }}
                                            </a>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
            @endif

            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>

</html>