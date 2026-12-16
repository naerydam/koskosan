<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use App\Models\Tagihan;

class BerandaPenyewaController extends Controller
{
    public function index()
    {
        $penyewa = Penyewa::findOrFail(session('user_id'));

        // Mengambil seluruh tagihan milik penyewa
        $riwayat = Tagihan::with('kamar')
            ->where('penyewa_id', $penyewa->id)
            ->latest()
            ->get();

        // Mengambil tagihan yang belum lunas
        $tagihan = Tagihan::with('kamar')
            ->where('penyewa_id', $penyewa->id)
            ->whereIn('status', [
                'Belum Dibayar',
                'Menunggu Verifikasi'
            ])
            ->latest()
            ->first();

        // Jika tidak ada tagihan aktif, ambil tagihan terbaru
        if (!$tagihan) {
            $tagihan = $riwayat->first();
        }

        return view('beranda_penyewa', compact(
            'penyewa',
            'tagihan',
            'riwayat'
        ));
    }
}
