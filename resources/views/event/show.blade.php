@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-800 font-medium mb-6 inline-block">
            &larr; Kembali ke Daftar Event
        </a>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-2">

                <div
                    class="bg-gradient-to-br from-indigo-600 to-purple-700 p-12 flex items-center justify-center text-white min-h-[400px]">
                    <div class="text-center">
                        <h2 class="text-5xl font-extrabold mb-4">{{ substr($event->name, 0, 1) }}</h2>
                        <p class="text-indigo-200 text-lg">Festivo Event</p>
                    </div>
                </div>

                <div class="p-10 flex flex-col justify-between">
                    <div>
                        <span
                            class="inline-block px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-bold tracking-wide uppercase mb-4">
                            Tiket Tersedia
                        </span>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $event->name }}</h1>
                        <p class="text-gray-500 mb-6">
                            {{ \Carbon\Carbon::parse($event->start_time)->format('l, d F Y • H:i') }} WIB
                            <br>
                            <span class="font-medium text-gray-700">📍 {{ $event->location }}</span>
                        </p>

                        <div class="prose text-gray-600 mb-8">
                            {{ $event->description }}
                        </div>
                    </div>

                    <div class="border-t pt-8">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm text-gray-500">Harga Tiket</p>
                                <p class="text-3xl font-bold text-gray-900">
                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Sisa Kuota</p>
                                <p
                                    class="text-xl font-semibold {{ $event->quota < 10 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $event->quota }}
                                </p>
                            </div>
                        </div>

                        @auth
                            <form action="{{ route('checkout.store', $event->slug) }}" method="POST" class="space-y-4">
                                @csrf

                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Jumlah
                                        Tiket</label>
                                    <select name="quantity" id="quantity"
                                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="1">1 Tiket</option>
                                        <option value="2">2 Tiket</option>
                                        <option value="3">3 Tiket</option>
                                        <option value="4">4 Tiket</option>
                                        <option value="5">5 Tiket</option>
                                    </select>
                                </div>

                                @error('message')
                                    <div class="bg-red-50 text-red-600 p-3 rounded-md text-sm">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <button type="submit"
                                    class="w-full bg-indigo-600 border border-transparent rounded-xl py-4 px-8 text-lg font-bold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition shadow-lg transform hover:-translate-y-1">
                                    Beli Tiket Sekarang 🎟️
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="block text-center w-full bg-gray-800 border border-transparent rounded-xl py-4 px-8 text-lg font-bold text-white hover:bg-gray-900 transition">
                                Login untuk Membeli
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
