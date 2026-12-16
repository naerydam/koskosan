<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Keluhan;
use App\Models\Penyewa;

class KeluhanController extends Controller
{
    // Menampilkan daftar keluhan untuk admin
    public function index()
    {
        $keluhans = Keluhan::with('penyewa')->latest()->get();

        $totalKeluhan = Keluhan::count();
        $keluhanBaru = Keluhan::where('status', 'Diajukan')->count();
        $keluhanSelesai = Keluhan::where('status', 'Selesai')->count();

        return view('keluhan_admin', compact(
            'keluhans',
            'totalKeluhan',
            'keluhanBaru',
            'keluhanSelesai'
        ));
    }

    // Menampilkan riwayat keluhan milik penyewa yang login
    public function penyewa()
    {
        $penyewaId = session('user_id');

        $keluhans = Keluhan::where('penyewa_id', $penyewaId)
            ->latest()
            ->get();

        return view('keluhan', compact('keluhans'));
    }

    // Menyimpan keluhan baru dari penyewa
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $penyewa = Penyewa::find(session('user_id'));

        if (!$penyewa) {
            return redirect('/login')
                ->with('error', 'Silakan login kembali.');
        }

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')
                ->store('foto_keluhan', 'public');
        }

        Keluhan::create([
            'penyewa_id' => $penyewa->id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'status' => 'Diajukan',
        ]);

        return redirect('/penyewa/keluhan')
            ->with('success', 'Keluhan berhasil dikirim.');
    }

    // Menampilkan detail keluhan untuk admin
    public function show($id)
    {
        $keluhan = Keluhan::with('penyewa')->findOrFail($id);

        return view('detail_keluhan', compact('keluhan'));
    }

    // Memperbarui status dan tanggapan admin
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Diajukan,Diproses,Selesai',
            'tanggapan' => 'nullable|string',
        ]);

        $keluhan = Keluhan::findOrFail($id);

        $keluhan->update([
            'status' => $request->status,
            'tanggapan' => $request->tanggapan,
        ]);

        return redirect('/admin/keluhan')
            ->with('success', 'Keluhan berhasil diperbarui.');
    }

    // Menghapus keluhan
    public function destroy($id)
    {
        $keluhan = Keluhan::findOrFail($id);

        if ($keluhan->foto && Storage::disk('public')->exists($keluhan->foto)) {
            Storage::disk('public')->delete($keluhan->foto);
        }

        $keluhan->delete();

        return redirect('/admin/keluhan')
            ->with('success', 'Keluhan berhasil dihapus.');
    }
}
