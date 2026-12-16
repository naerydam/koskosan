<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    // Menampilkan pembayaran untuk admin
    public function index()
    {
        $pembayarans = Pembayaran::with([
            'tagihan.penyewa',
            'tagihan.kamar'
        ])->latest()->get();

        return view('pembayaran_admin', compact('pembayarans'));
    }

    // Menampilkan tagihan milik penyewa yang belum dibayar
    public function upload()
    {
        $tagihans = Tagihan::with('kamar')
            ->where('penyewa_id', session('user_id'))
            ->where('status', 'Belum Dibayar')
            ->latest()
            ->get();

        return view('upload_bukti_bayar', compact('tagihans'));
    }

    // Memproses upload bukti pembayaran
    public function store(Request $request)
    {
        $request->validate([
            'tagihan_id' => 'required|exists:tagihans,id',
            'tanggal_bayar' => 'required|date',
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Pastikan tagihan benar-benar milik penyewa yang login
        $tagihan = Tagihan::where('penyewa_id', session('user_id'))
            ->findOrFail($request->tagihan_id);

        if ($tagihan->status != 'Belum Dibayar') {
            return back()->withErrors([
                'tagihan_id' => 'Tagihan ini tidak dapat dibayar saat ini.'
            ])->withInput();
        }

        // Simpan file bukti pembayaran
        $file = $request->file('bukti_bayar')
            ->store('bukti_pembayaran', 'public');

        DB::transaction(function () use ($request, $tagihan, $file) {
            Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'jumlah' => $tagihan->nominal,
                'bukti_bayar' => $file,
                'status' => 'Menunggu Verifikasi',
                'tanggal_bayar' => $request->tanggal_bayar,
            ]);

            // Ubah status tagihan
            $tagihan->update([
                'status' => 'Menunggu Verifikasi'
            ]);
        });

        return redirect('/penyewa/tagihan')
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }

    // Menyetujui pembayaran oleh admin
    public function verifikasi($id)
    {
        $pembayaran = Pembayaran::with('tagihan')
            ->findOrFail($id);

        DB::transaction(function () use ($pembayaran) {
            $pembayaran->update([
                'status' => 'Terverifikasi'
            ]);

            $pembayaran->tagihan->update([
                'status' => 'Lunas'
            ]);
        });

        return redirect('/admin/pembayaran')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    // Menolak pembayaran oleh admin
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        $pembayaran = Pembayaran::with('tagihan')
            ->findOrFail($id);

        DB::transaction(function () use ($pembayaran, $request) {
            $pembayaran->update([
                'status' => 'Ditolak',
                'catatan' => $request->catatan,
            ]);

            $pembayaran->tagihan->update([
                'status' => 'Belum Dibayar'
            ]);
        });

        return redirect('/admin/pembayaran')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
