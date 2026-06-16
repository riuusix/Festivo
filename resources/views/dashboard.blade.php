<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Member') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">Halo, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-gray-600">Selamat datang kembali di Festivo. Siap untuk event seru hari ini?</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div
                    class="bg-indigo-600 overflow-hidden shadow-lg sm:rounded-2xl text-white relative group transition hover:-translate-y-1">
                    <div class="p-8">
                        <div class="text-indigo-200 text-sm font-bold uppercase tracking-wider mb-1">Koleksi</div>
                        <h4 class="text-3xl font-extrabold mb-4">Tiket Saya</h4>
                        <p class="text-indigo-100 mb-6 text-sm">Lihat semua tiket event yang sudah kamu beli dan siap
                            digunakan.</p>
                        <a href="{{ route('tickets.index') }}"
                            class="inline-block bg-white text-indigo-700 font-bold py-2 px-6 rounded-lg shadow hover:bg-gray-100 transition">
                            Lihat Tiket &rarr;
                        </a>
                    </div>
                    <div
                        class="absolute -right-6 -bottom-6 w-32 h-32 bg-white opacity-10 rounded-full group-hover:scale-150 transition duration-500">
                    </div>
                </div>

                <div
                    class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 hover:shadow-md transition">
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-xl font-bold text-gray-800">Cari Event Baru</h4>
                            <span
                                class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-bold">Hot</span>
                        </div>
                        <p class="text-gray-500 mb-6 text-sm">Jangan lewatkan konser dan seminar terbaru minggu ini.</p>
                        <a href="{{ route('home') }}" class="text-indigo-600 font-bold hover:underline">
                            Jelajahi Sekarang &rarr;
                        </a>
                    </div>
                </div>

                @if (Auth::user()->role === 'gatekeeper' || Auth::user()->email === 'admin@festivo.com')
                    <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-700 text-white">
                        <div class="p-8">
                            <h4 class="text-xl font-bold text-white mb-2">🔥 Gatekeeper Area</h4>
                            <p class="text-gray-400 mb-6 text-sm">Validasi tiket pengunjung dengan cepat menggunakan
                                kamera.</p>
                            <a href="{{ route('scan.index') }}"
                                class="block w-full text-center bg-indigo-500 hover:bg-indigo-600 py-3 rounded-lg font-bold transition">
                                Buka Scanner
                            </a>
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
