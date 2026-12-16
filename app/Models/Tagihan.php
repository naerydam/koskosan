<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihans';

    protected $fillable = [
        'penyewa_id',
        'kamar_id',
        'bulan',
        'tahun',
        'nominal',
        'tanggal_tagihan',
        'tanggal_jatuh_tempo',
        'status',
    ];

    // Relasi ke data penyewa
    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class);
    }

    // Relasi ke data kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}
