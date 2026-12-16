<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $fillable = [
        'tagihan_id',
        'jumlah',
        'bukti_bayar',
        'status',
        'catatan',
        'tanggal_bayar',
    ];

    // Relasi ke tagihan
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }
}
