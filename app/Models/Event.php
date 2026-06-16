<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Ini artinya: Semua kolom boleh diisi (tidak ada yang dijaga/guarded)
    protected $guarded = [];

    // Kita siapkan relasi sekalian ya
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
