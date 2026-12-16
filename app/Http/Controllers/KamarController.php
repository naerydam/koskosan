<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;

class KamarController extends Controller
{
    // Menampilkan data kamar
    public function index()
    {
        $kamars = Kamar::latest()->get();

        return view('data_kamar', compact('kamars'));
    }

    // Menampilkan form tambah kamar di halaman Data Kamar
    public function create()
    {
        $kamars = Kamar::latest()->get();

        return view('data_kamar', [
            'kamars' => $kamars,
            'tambahKamar' => true
        ]);
    }

    // Menyimpan data kamar
    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|string|max:255|unique:kamars,nomor_kamar',
            'tipe' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:Tersedia,Terisi',
        ]);

        Kamar::create([
            'nomor_kamar' => $request->nomor_kamar,
            'tipe' => $request->tipe,
            'harga' => $request->harga,
            'fasilitas' => $request->fasilitas,
            'status' => $request->status,
        ]);

        return redirect('/admin/kamar')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // Menampilkan form edit kamar di halaman Data Kamar
    public function edit($id)
    {
        $kamars = Kamar::latest()->get();
        $editKamar = Kamar::findOrFail($id);

        return view('data_kamar', [
            'kamars' => $kamars,
            'editKamar' => $editKamar
        ]);
    }

    // Memperbarui data kamar
    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        $request->validate([
            'nomor_kamar' => 'required|string|max:255|unique:kamars,nomor_kamar,' . $id,
            'tipe' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:Tersedia,Terisi',
        ]);

        $kamar->update([
            'nomor_kamar' => $request->nomor_kamar,
            'tipe' => $request->tipe,
            'harga' => $request->harga,
            'fasilitas' => $request->fasilitas,
            'status' => $request->status,
        ]);

        return redirect('/admin/kamar')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus data kamar
    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

        return redirect('/admin/kamar')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
