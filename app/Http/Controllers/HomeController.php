<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        // Logic: Ambil semua data event, urutkan dari yang terbaru
        $events = Event::latest()->get();

        // Kirim data $events ke view 'home'
        return view('home', compact('events'));
    }

    public function show($slug): View
    {
        // Cari event berdasarkan slug, kalau tidak ada tampilkan 404
        $event = Event::where('slug', $slug)->firstOrFail();

        return view('event.show', compact('event'));
    }
}
