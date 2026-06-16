@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Tiket Saya 🎟️</h1>

        @if ($tickets->isEmpty())
            <div class="text-center py-20 bg-white rounded-xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-lg">Kamu belum memiliki tiket aktif.</p>
                <a href="{{ route('home') }}" class="text-indigo-600 font-bold hover:underline mt-2 inline-block">Cari Event
                    Sekarang</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($tickets as $ticket)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden flex flex-col">

                        <div class="bg-indigo-600 p-4 text-white text-center">
                            <h3 class="font-bold text-lg leading-tight">{{ $ticket->event->name }}</h3>
                            <p class="text-xs text-indigo-200 mt-1">
                                {{ \Carbon\Carbon::parse($ticket->event->start_time)->format('d M Y, H:i') }} WIB
                            </p>
                        </div>

                        <div class="p-6 flex flex-col items-center flex-1 justify-center bg-white relative">
                            <div class="absolute top-1/2 -left-3 w-6 h-6 bg-gray-50 rounded-full"></div>
                            <div class="absolute top-1/2 -right-3 w-6 h-6 bg-gray-50 rounded-full"></div>

                            <div class="mb-4 border-4 border-gray-900 p-2 rounded-lg">
                                {{ QrCode::size(150)->generate($ticket->ticket_code) }}
                            </div>

                            <p class="text-xs text-gray-400 font-mono mb-1">KODE TIKET</p>
                            <p class="text-lg font-bold text-gray-900 font-mono tracking-widest">{{ $ticket->ticket_code }}
                            </p>
                        </div>

                        <div class="bg-gray-50 p-4 border-t border-gray-100 text-center">
                            @if ($ticket->is_checked_in)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Sudah Dipakai
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Belum Dipakai (Valid)
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
