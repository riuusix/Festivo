<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Tambahkan baris ini:
    // Artinya: Tidak ada kolom yang dijaga (semua boleh diisi)
    protected $guarded = [];

    // Relasi yang sudah ada biarkan saja
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
