<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Transaction;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    // Method untuk memproses pembelian tiket
    public function store(Request $request, $slug)
    {
        // 1. Validasi Input (Max beli 5 tiket sekali transaksi)
        $request->validate([
            'quantity' => 'required|integer|min:1|max:5',
        ]);

        // 2. Mulai Database Transaction (PENTING!)
        // Jika ada error di tengah jalan, semua perubahan dibatalkan (Rollback)
        return DB::transaction(function () use ($request, $slug) {

            // --- LOGIC RACE CONDITION ---
            // Kita kunci baris event ini. User lain yang mau beli harus ANTRI
            // sampai proses user ini selesai.
            $event = Event::where('slug', $slug)->lockForUpdate()->firstOrFail();

            sleep(10);

            // 3. Cek Stok
            if ($event->quota < $request->quantity) {
                // Kalau habis, lempar error balik ke halaman sebelumnya
                return view('checkout.failed', compact('event'));
            }

            // 4. Kurangi Stok
            $event->decrement('quota', $request->quantity);

            // 5. Buat Data Transaksi
            $totalPrice = $event->price * $request->quantity;
            $trxCode = 'TRX-' . strtoupper(Str::random(6)) . '-' . time();

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'event_id' => $event->id,
                'transaction_code' => $trxCode,
                'quantity' => $request->quantity,
                'total_amount' => $totalPrice,
                'status' => 'PENDING', // Belum bayar
                'payment_date' => null,
            ]);

            // 6. Generate Tiket Fisik (Looping sebanyak quantity)
            for ($i = 0; $i < $request->quantity; $i++) {
                Ticket::create([
                    'transaction_id' => $transaction->id,
                    'event_id' => $event->id,
                    'ticket_code' => 'TIKET-' . strtoupper(Str::random(8)),
                    'is_checked_in' => false
                ]);
            }

            // 7. Redirect ke Halaman Pembayaran
            return redirect()->route('checkout.show', $transaction->transaction_code);
        });
    }

    // Menampilkan Halaman Pembayaran (Mock Payment)
    public function show($code)
    {
        $transaction = Transaction::where('transaction_code', $code)
            ->with(['event', 'user'])
            ->firstOrFail();

        return view('checkout.payment', compact('transaction'));
    }

    public function pay($code): JsonResponse
    {
        $transaction = Transaction::where('transaction_code', $code)
            ->where('status', 'PENDING')
            ->firstOrFail();

        // Simulasi proses bank (loading ceritanya)
        sleep(1);

        // Update status jadi LUNAS
        $transaction->update([
            'status' => 'PAID',
            'payment_date' => now(),
        ]);

        return response()->json([
            'message' => 'Pembayaran berhasil dikonfirmasi!',
            'redirect_url' => route('tickets.index') // <--- GANTI JADI INI
        ]);
    }

    public function failed($slug)
    {
        // Ambil data event buat ditampilkan di halaman sedih
        $event = Event::where('slug', $slug)->firstOrFail();

        return view('checkout.failed', compact('event'));
    }
}
