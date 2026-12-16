<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tagihan;
use App\Models\Penyewa;
use App\Models\Kamar;

class TagihanController extends Controller
{
    // Menampilkan seluruh tagihan admin
    public function index()
    {
        $tagihans = Tagihan::with(['penyewa', 'kamar'])
            ->latest()
            ->get();

        return view('tagihan', compact('tagihans'));
    }

    // Menampilkan tagihan penyewa
    public function penyewa()
    {
        $penyewaId = session('user_id');

        $tagihans = Tagihan::with(['penyewa', 'kamar'])
            ->where('penyewa_id', $penyewaId)
            ->latest()
            ->get();

        return view('tagihan_penyewa', compact('tagihans'));
    }

    // Menampilkan form tambah tagihan
    public function create()
    {
        $penyewas = Penyewa::all();
        $kamars = Kamar::all();
        $tagihans = Tagihan::with(['penyewa', 'kamar'])->latest()->get();

        return view('tagihan', compact(
            'penyewas',
            'kamars',
            'tagihans'
        ))->with('tambahTagihan', true);
    }

    // Menyimpan tagihan
    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id' => 'required|exists:penyewas,id',
            'kamar_id' => 'required|exists:kamars,id',
            'bulan' => 'required|string',
            'tahun' => 'required|integer|min:2020|max:2100',
            'nominal' => 'required|numeric|min:0',
            'tanggal_tagihan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_tagihan',
            'status' => 'required|in:Belum Dibayar,Menunggu Verifikasi,Lunas',
        ]);

        Tagihan::create($request->only([
            'penyewa_id',
            'kamar_id',
            'bulan',
            'tahun',
            'nominal',
            'tanggal_tagihan',
            'tanggal_jatuh_tempo',
            'status',
        ]));

        return redirect('/admin/tagihan')
            ->with('success', 'Tagihan berhasil ditambahkan.');
    }

    // Menampilkan form edit tagihan
    public function edit($id)
    {
        $editTagihan = Tagihan::findOrFail($id);
        $penyewas = Penyewa::all();
        $kamars = Kamar::all();
        $tagihans = Tagihan::with(['penyewa', 'kamar'])->latest()->get();

        return view('tagihan', compact(
            'editTagihan',
            'penyewas',
            'kamars',
            'tagihans'
        ));
    }

    // Memperbarui tagihan
    public function update(Request $request, $id)
    {
        $tagihan = Tagihan::findOrFail($id);

        $request->validate([
            'penyewa_id' => 'required|exists:penyewas,id',
            'kamar_id' => 'required|exists:kamars,id',
            'bulan' => 'required|string',
            'tahun' => 'required|integer|min:2020|max:2100',
            'nominal' => 'required|numeric|min:0',
            'tanggal_tagihan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_tagihan',
            'status' => 'required|in:Belum Dibayar,Menunggu Verifikasi,Lunas',
        ]);

        $tagihan->update($request->only([
            'penyewa_id',
            'kamar_id',
            'bulan',
            'tahun',
            'nominal',
            'tanggal_tagihan',
            'tanggal_jatuh_tempo',
            'status',
        ]));

        return redirect('/admin/tagihan')
            ->with('success', 'Tagihan berhasil diperbarui.');
    }

    // Menghapus tagihan
    public function destroy($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $tagihan->delete();

        return redirect('/admin/tagihan')
            ->with('success', 'Tagihan berhasil dihapus.');
    }
}
