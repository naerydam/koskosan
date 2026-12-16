<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
    protected $fillable = [
        'penyewa_id',
        'judul',
        'deskripsi',
        'foto',
        'status',
        'tanggapan',
    ];

    // Relasi keluhan dengan penyewa
    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class);
    }
}