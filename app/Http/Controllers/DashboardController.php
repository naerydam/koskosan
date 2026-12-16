<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewa;
use App\Models\Kamar;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Keluhan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Data penyewa
        $penyewa = Penyewa::latest()->get();

        // Statistik kamar
        $totalKamar = Kamar::count();
        $kamarTerisi = Kamar::where('status', 'Terisi')->count();
        $kamarKosong = Kamar::where('status', 'Tersedia')->count();

        // Persentase kamar terisi
        $persentaseTerisi = $totalKamar > 0
            ? round(($kamarTerisi / $totalKamar) * 100)
            : 0;

        // TOTAL PEMASUKAN SELURUH PEMBAYARAN TERVERIFIKASI
        $totalPemasukan = Pembayaran::where('status', 'Terverifikasi')
            ->sum('jumlah');

        $pemasukan = 'Rp ' . number_format(
            $totalPemasukan,
            0,
            ',',
            '.'
        );

        // Jumlah tagihan yang belum lunas
        $jumlahTagihan = Tagihan::whereIn('status', [
            'Belum Dibayar',
            'Menunggu Verifikasi'
        ])->count();

        // Grafik pemasukan enam bulan terakhir
        $dataGrafik = [];
        $grafikLabel = [];

        for ($i = 5; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subMonths($i);

            $total = Pembayaran::where('status', 'Terverifikasi')
                ->whereMonth('tanggal_bayar', $tanggal->month)
                ->whereYear('tanggal_bayar', $tanggal->year)
                ->sum('jumlah');

            $dataGrafik[] = $total;

            $grafikLabel[] = $tanggal
                ->locale('id')
                ->translatedFormat('M');
        }

        $maksimumGrafik = max($dataGrafik) ?: 1;

        $grafik = array_map(function ($nilai) use ($maksimumGrafik) {
            return max(3, round(($nilai / $maksimumGrafik) * 100));
        }, $dataGrafik);

        // Pembayaran yang menunggu verifikasi
        $menungguVerifikasi = Pembayaran::with([
            'tagihan.penyewa',
            'tagihan.kamar'
        ])
            ->where('status', 'Menunggu Verifikasi')
            ->latest()
            ->get();

        // Keluhan terbaru
        $keluhanTerbaru = Keluhan::with('penyewa')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'penyewa',
            'totalKamar',
            'kamarTerisi',
            'kamarKosong',
            'persentaseTerisi',
            'pemasukan',
            'jumlahTagihan',
            'grafik',
            'grafikLabel',
            'dataGrafik',
            'menungguVerifikasi',
            'keluhanTerbaru'
        ));
    }
}
