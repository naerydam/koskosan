<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Keluhan;

class LaporanController extends Controller
{
    // Menampilkan laporan
    public function index(Request $request)
    {
        return $this->filter($request);
    }

    // Filter laporan berdasarkan bulan dan tahun
    public function filter(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|min:2020|max:2100',
        ]);

        $query = Pembayaran::with([
            'tagihan.penyewa',
            'tagihan.kamar'
        ]);

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_bayar', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_bayar', $request->tahun);
        }

        $laporans = $query->latest()->get();

        $totalKamar = Kamar::count();
        $totalPenyewa = Penyewa::count();

        $kamarTerisi = Kamar::where('status', 'Terisi')->count();
        $kamarKosong = Kamar::where('status', 'Tersedia')->count();

        $totalTagihan = Tagihan::count();

        $totalPembayaran = (clone $query)
            ->where('status', 'Terverifikasi')
            ->sum('jumlah');

        $jumlahPembayaran = (clone $query)
            ->where('status', 'Terverifikasi')
            ->count();

        $keluhanBelumSelesai = Keluhan::where(
            'status',
            '!=',
            'Selesai'
        )->count();

        return view('laporan_admin', compact(
            'laporans',
            'totalKamar',
            'totalPenyewa',
            'kamarTerisi',
            'kamarKosong',
            'totalTagihan',
            'totalPembayaran',
            'jumlahPembayaran',
            'keluhanBelumSelesai'
        ))->with([
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ]);
    }

    // Mencetak laporan
    public function cetak(Request $request)
    {
        $query = Pembayaran::with([
            'tagihan.penyewa',
            'tagihan.kamar'
        ]);

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_bayar', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_bayar', $request->tahun);
        }

        $laporans = $query->latest()->get();

        return view('laporan_cetak', compact('laporans'));
    }
}
