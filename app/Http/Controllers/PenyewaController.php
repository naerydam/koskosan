<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class PenyewaController extends Controller
{
    // Menampilkan seluruh data penyewa
    public function index()
    {
        $penyewa = Penyewa::latest()->get();

        return view('data_penyewa', compact('penyewa'));
    }

    // Menampilkan halaman registrasi
    public function create()
    {
        return view('registrasi');
    }

    // Menyimpan data penyewa baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|min:3|max:20|unique:penyewas,username',
            'email' => 'required|email|unique:penyewas,email',
            'nomor_telepon' => 'required|string|max:20',
            'alamat' => 'required|string|max:500',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Penyewa::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/admin')
            ->with('success', 'Penyewa berhasil ditambahkan.');
    }

    // Menampilkan form edit penyewa
    public function edit($id)
    {
        $penyewa = Penyewa::latest()->get();

        $editPenyewa = Penyewa::findOrFail($id);

        return view('dashboard', compact(
            'penyewa',
            'editPenyewa'
        ));
    }

    // Memperbarui data penyewa
    public function update(Request $request, $id)
    {
        $penyewa = Penyewa::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'min:3',
                'max:20',
                Rule::unique('penyewas', 'username')->ignore($penyewa->id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('penyewas', 'email')->ignore($penyewa->id),
            ],
            'nomor_telepon' => 'required|string|max:20',
            'alamat' => 'required|string|max:500',
        ]);

        $penyewa->update([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect('/admin')
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    // Menghapus data penyewa
    public function destroy($id)
    {
        $penyewa = Penyewa::findOrFail($id);

        try {
            $penyewa->delete();

            return redirect('/admin')
                ->with('success', 'Data penyewa berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect('/admin')
                ->with('error', 'Penyewa tidak dapat dihapus karena masih memiliki data tagihan atau transaksi.');
        }
    }
}
