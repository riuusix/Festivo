@extends('layouts.app')

@section('content')
    {{-- BAGIAN 1: HERO SECTION --}}
    <div class="relative bg-white overflow-hidden mb-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">

                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl mb-4">
                            <span class="block xl:inline">Booking tiket event</span>
                            {{-- FIX: Kita pakai style manual untuk memastikan gradasi teks jalan di semua browser --}}
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600"
                                style="-webkit-background-clip: text; background-clip: text;">
                                jadi lebih gampang.
                            </span>
                        </h1>
                        <p
                            class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Sistem manajemen event kampus & publik terlengkap. Dapatkan tiket konser, seminar, dan workshop
                            favoritmu dalam hitungan detik.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start gap-3">
                            <div class="rounded-md shadow">
                                <a href="#event-list"
                                    class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10 transition">
                                    Lihat Event
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0">
                                <a href="{{ route('tickets.index') }}"
                                    class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:py-4 md:text-lg md:px-10 transition">
                                    Cek Tiketmu
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        {{-- FIX: Gambar Hiasan Kanan (Pattern Dots) --}}
        {{-- Saya hapus viewBox agar ukurannya pixel-perfect (tidak melar jadi raksasa) --}}
        <div
            class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-gray-50 flex items-center justify-center overflow-hidden">
            <svg class="absolute w-full h-full text-gray-200 opacity-50" fill="currentColor">
                <defs>
                    <pattern id="pattern-dots" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="2" class="text-indigo-200" fill="currentColor" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#pattern-dots)" />
            </svg>

            {{-- Tambahan: Gradient overlay biar pattern-nya agak pudar di pinggir --}}
            <div class="absolute inset-0 bg-gradient-to-l from-transparent to-white"></div>
        </div>
    </div>


    {{-- BAGIAN 2: EVENT LIST --}}
    <div id="event-list" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">

        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Jelajahi Event Terbaru
            </h2>
            <p class="max-w-xl mt-3 mx-auto text-lg text-gray-500">
                Pilih event yang cocok dengan minatmu dan amankan tiketnya sekarang.
            </p>
        </div>

        <div class="grid gap-8 lg:grid-cols-3 sm:grid-cols-2 grid-cols-1">
            @foreach ($events as $event)
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300 flex flex-col h-full transform hover:-translate-y-1">

                    {{-- Placeholder Gambar --}}
                    <div
                        class="h-48 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-4xl shadow-inner relative overflow-hidden group">
                        <span class="relative z-10">{{ substr($event->name, 0, 1) }}</span>
                        {{-- Efek kilau di background --}}
                        <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition duration-500">
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex-1">
                            <div class="flex items-center text-sm font-medium text-indigo-600 mb-2">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ \Carbon\Carbon::parse($event->start_time)->format('d M Y, H:i') }} WIB
                            </div>

                            <a href="{{ route('event.show', $event->slug) }}" class="block group">
                                <h3
                                    class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition line-clamp-2">
                                    {{ $event->name }}</h3>
                                <p class="mt-3 text-base text-gray-500 line-clamp-2">
                                    {{ $event->description }}
                                </p>
                            </a>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="text-xs text-gray-400 uppercase font-bold tracking-wider">Harga</span>
                                <div class="text-lg font-bold text-gray-900">
                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                </div>
                            </div>
                            <a href="{{ route('event.show', $event->slug) }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-bold rounded-lg text-white bg-gray-900 hover:bg-gray-800 transition shadow-lg hover:shadow-xl">
                                Beli Tiket
                            </a>
                        </div>

                        <div class="mt-3 flex justify-between items-center">
                            <span
                                class="text-xs {{ $event->quota > 10 ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }} px-2 py-1 rounded-full font-medium border {{ $event->quota > 10 ? 'border-green-100' : 'border-red-100' }}">
                                Stok: {{ $event->quota }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($events->isEmpty())
            <div class="text-center py-20 bg-gray-50 rounded-3xl border border-dashed border-gray-300">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <p class="mt-2 text-sm text-gray-500">Belum ada event yang tersedia saat ini.</p>
            </div>
        @endif

    </div>
@endsection
