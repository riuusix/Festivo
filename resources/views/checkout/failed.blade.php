@extends('layouts.app')

@section('content')
    <div class="min-h-[60vh] flex flex-col items-center justify-center px-4">

        <div
            class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden text-center border border-gray-100 p-8 transform transition-all hover:scale-105">

            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-red-100 mb-6 animate-pulse">
                <svg class="h-12 w-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h2 class="text-3xl font-black text-gray-900 mb-2">YAH, TELAT! 😭</h2>

            <div class="bg-red-50 border border-red-100 rounded-xl p-4 mb-6">
                <p class="text-red-800 font-medium">
                    Tiket untuk event <br>
                    <span class="font-bold text-lg text-red-900">"{{ $event->name }}"</span>
                </p>
                <p class="text-sm text-red-600 mt-2">
                    Barusan banget habis terjual (Sold Out) saat kamu sedang mengantre.
                </p>
            </div>

            <p class="text-gray-500 mb-8 text-sm">
                Jangan menyerah! Masih banyak event seru lainnya yang menunggu kamu.
            </p>

            <div class="space-y-3">
                <a href="{{ route('home') }}"
                    class="block w-full bg-indigo-600 text-white font-bold py-4 rounded-xl hover:bg-indigo-700 transition shadow-lg">
                    Cari Event Lain 🚀
                </a>

                <a href="{{ route('event.show', $event->slug) }}"
                    class="block w-full bg-white text-gray-500 font-bold py-3 rounded-xl hover:bg-gray-50 transition border border-gray-200">
                    Kembali ke Halaman Event
                </a>
            </div>

        </div>
    </div>
@endsection
