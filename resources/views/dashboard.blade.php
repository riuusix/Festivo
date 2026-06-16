<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700 leading-tight">
            {{ __('Dashboard Member') }}
        </h2>
    </x-slot>

    <!-- Background dengan Animated Blobs -->
    <div class="py-12 bg-slate-50 min-h-screen relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-[30rem] h-[30rem] bg-indigo-300/20 rounded-full blur-3xl pointer-events-none animate-pulse"
            style="animation-duration: 4s;"></div>
        <div class="absolute bottom-10 left-0 -ml-20 w-[25rem] h-[25rem] bg-fuchsia-300/20 rounded-full blur-3xl pointer-events-none animate-pulse"
            style="animation-duration: 6s;"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">

            <!-- Welcome Banner: Glassmorphism & Gradient Text -->
            <div
                class="bg-white/60 backdrop-blur-xl overflow-hidden shadow-sm sm:rounded-3xl border border-white mb-10 transition-all duration-500 hover:shadow-lg hover:bg-white/80">
                <div class="p-8 md:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <h3 class="text-3xl font-extrabold tracking-tight text-slate-800 mb-2">
                            Halo, <span
                                class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-fuchsia-600">{{ Auth::user()->name }}</span>!
                            👋
                        </h3>
                        <p class="text-slate-500 text-base md:text-lg">
                            Selamat datang kembali di <span class="font-bold text-indigo-600">Festivo</span>. Siap untuk
                            menjelajahi event seru hari ini?
                        </p>
                    </div>
                    <div class="shrink-0 self-start md:self-center">
                        <span
                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm">
                            <span class="w-2 h-2 mr-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            Akun Terverifikasi
                        </span>
                    </div>
                </div>
            </div>

            <!-- Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">

                <!-- 1. Card Tiket (Deep Indigo Gradient) -->
                <div
                    class="bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-indigo-500/30 sm:rounded-3xl text-white relative group transition-all duration-500 ease-out hover:-translate-y-2">
                    <div class="p-8 relative z-10 h-full flex flex-col justify-between">
                        <div>
                            <div
                                class="text-indigo-200 text-xs font-bold uppercase tracking-widest mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                    </path>
                                </svg>
                                Koleksi Digital
                            </div>
                            <h4 class="text-3xl font-extrabold mb-4 tracking-tight">Tiket Saya</h4>
                            <p class="text-indigo-100/80 mb-8 text-sm leading-relaxed">
                                Akses cepat ke seluruh tiket acara yang telah diamankan. Siapkan untuk proses check-in
                                di lokasi.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('tickets.index') }}"
                                class="inline-flex items-center bg-white text-indigo-700 font-bold text-sm py-3 px-6 rounded-xl shadow-md hover:scale-105 transition-transform duration-300">
                                Lihat Tiket
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1.5 transition-transform duration-300"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- Dekorasi Lingkaran -->
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition duration-700 ease-out">
                    </div>
                    <div
                        class="absolute -left-10 -bottom-10 w-32 h-32 bg-indigo-900/40 rounded-full blur-xl group-hover:scale-150 transition duration-700 ease-out">
                    </div>
                </div>

                <!-- 2. Card Eksplorasi (Clean White with Soft Hover) -->
                <div
                    class="bg-white overflow-hidden shadow-sm hover:shadow-xl sm:rounded-3xl border border-slate-100 transition-all duration-500 hover:-translate-y-2 group">
                    <div class="p-8 h-full flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="text-slate-400 text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Eksplorasi
                                </span>
                                <span
                                    class="bg-rose-50 text-rose-600 text-xs px-3 py-1 rounded-full font-bold border border-rose-100 animate-pulse">
                                    🔥 Hot
                                </span>
                            </div>
                            <h4 class="text-3xl font-extrabold text-slate-800 mb-4 tracking-tight">Cari Event</h4>
                            <p class="text-slate-500 text-sm leading-relaxed mb-8">
                                Temukan panggung musik terkeren, pameran seni, dan seminar inspiratif terdekat minggu
                                ini.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('home') }}"
                                class="inline-flex items-center text-indigo-600 font-bold text-sm hover:text-indigo-800 transition-colors">
                                Jelajahi Sekarang
                                <svg class="w-5 h-5 ml-1 transform group-hover:translate-x-2 transition-transform duration-300"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3. Card Gatekeeper (Elegant Dark) -->
                @if (Auth::user()->role === 'gatekeeper' || Auth::user()->email === 'admin@festivo.com')
                    <div
                        class="bg-gradient-to-b from-slate-800 to-slate-950 overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-slate-900/50 sm:rounded-3xl border border-slate-700 relative group transition-all duration-500 ease-out hover:-translate-y-2">
                        <div class="p-8 h-full flex flex-col justify-between relative z-10">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <div
                                        class="text-amber-400 text-xs font-bold uppercase tracking-widest flex items-center bg-amber-400/10 px-3 py-1.5 rounded-lg border border-amber-400/20 backdrop-blur-sm">
                                        <span class="w-1.5 h-1.5 mr-2 bg-amber-400 rounded-full animate-ping"></span>
                                        Staf Lapangan
                                    </div>
                                    <svg class="w-6 h-6 text-slate-500 group-hover:text-amber-400 transition-colors duration-300"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h2a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                    </svg>
                                </div>

                                <h4 class="text-3xl font-extrabold text-white mb-3 tracking-tight">Scanner QR</h4>

                                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                                    Modul validasi e-Tiket penonton. Mendukung <span
                                        class="text-amber-400 font-medium">real-time sync</span> via kamera device.
                                </p>
                            </div>

                            <div>
                                <a href="{{ route('scan.index') }}"
                                    class="block w-full text-center bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-slate-900 font-extrabold text-sm py-4 rounded-xl shadow-lg shadow-orange-500/20 hover:shadow-orange-500/40 transition-all duration-300 hover:scale-[1.02]">
                                    Buka Kamera
                                </a>
                            </div>
                        </div>

                        <!-- Dekorasi Pattern -->
                        <div
                            class="absolute inset-0 bg-[radial-gradient(#f59e0b04_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none group-hover:opacity-50 transition-opacity duration-500">
                        </div>
                        <div
                            class="absolute -right-10 -bottom-10 w-40 h-40 bg-orange-500/10 rounded-full blur-2xl group-hover:bg-orange-500/20 transition duration-700 ease-out">
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
