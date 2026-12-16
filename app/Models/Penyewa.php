<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    protected $table = 'penyewas';

    protected $fillable = [
        'nama_lengkap',
        'username',
        'email',
        'nomor_telepon',
        'alamat',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // Relasi penyewa memiliki banyak keluhan
    public function keluhans()
    {
        return $this->hasMany(Keluhan::class);
    }
}