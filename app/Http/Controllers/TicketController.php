<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        // Ambil tiket milik user yang sedang login
        // Kita juga ambil data Event-nya biar bisa tampilkan nama event
        $tickets = Ticket::with(['event', 'transaction'])
            ->whereHas('transaction', function ($query) {
                $query->where('user_id', Auth::id())
                    ->where('status', 'PAID'); // Hanya yang sudah lunas
            })
            ->latest()
            ->get();

        return view('tickets.index', compact('tickets'));
    }
}
