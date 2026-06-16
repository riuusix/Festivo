<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $guarded = [];

    // Relasi ke Transaksi (Induknya)
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    // Relasi ke Event (TAMBAHKAN INI)
    // Supaya kita bisa panggil $ticket->event->name
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
