<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    // 1. Tampilkan Halaman Scanner (Kamera)
    public function index()
    {
        // Idealnya di sini dicek: if(auth()->user()->role !== 'gatekeeper') abort(403);
        return view('scan.index');
    }

    // 2. Proses Validasi QR (Dipanggil via AJAX)
    public function validateQr(Request $request)
    {
        $code = $request->qr_code;

        // Cari tiket berdasarkan kode
        $ticket = Ticket::where('ticket_code', $code)->with('event', 'transaction.user')->first();

        // Skenario 1: Tiket Tidak Ditemukan
        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket TIDAK DITEMUKAN! ❌'
            ]);
        }

        // Skenario 2: Tiket Sudah Pernah Dipakai (Gatekeeper curang atau user nakal)
        if ($ticket->is_checked_in) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket SUDAH DIPAKAI pada: ' . $ticket->checked_in_at . ' ⚠️',
                'user' => $ticket->transaction->user->name
            ]);
        }

        // Skenario 3: Tiket Valid -> Update Database
        $ticket->update([
            'is_checked_in' => true,
            'checked_in_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in BERHASIL! Silakan masuk. ✅',
            'event' => $ticket->event->name,
            'user' => $ticket->transaction->user->name
        ]);
    }
}
