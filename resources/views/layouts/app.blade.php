<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Festivo') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-800">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
                        Festivo<span class="text-gray-800">.</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        {{ __('Cari Event') }}
                    </x-nav-link>

                    <x-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.index')">
                        {{ __('Tiket Saya 🎟️') }}
                    </x-nav-link>

                    {{-- KODE YANG BENAR (Aman untuk Tamu) --}}
                    @auth
                        @if (Auth::user()->role === 'gatekeeper' || Auth::user()->role === 'admin')
                            <x-nav-link :href="route('scan.index')" :active="request()->routeIs('scan.index')" class="text-indigo-600 font-bold">
                                {{ __('📷 Scan QR') }}
                            </x-nav-link>
                        @endif

                        @if (Auth::user()->role === 'admin')
                            <x-nav-link :href="route('admin.events.create')" :active="request()->routeIs('admin.events.create')"
                                class="text-red-600 font-extrabold border-red-500">
                                {{ __('+ Buat Event') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                            <span class="text-sm text-gray-500 mr-4">Hi, {{ Auth::user()->name }}</span>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="text-sm font-medium text-red-600 hover:text-red-800 border border-red-200 bg-red-50 px-3 py-1 rounded-md transition">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-gray-500 hover:text-gray-900">Login</a>
                        <a href="{{ route('register') }}"
                            class="ml-4 px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-10">
        @yield('content')

        @if (isset($slot))
            {{ $slot }}
        @endif
    </main>

    <footer class="bg-white border-t border-gray-200 mt-12 py-8 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Festivo Project by Budi.
    </footer>
</body>

</html>
