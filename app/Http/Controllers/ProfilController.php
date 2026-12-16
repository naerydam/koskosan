<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    // Menampilkan profil penyewa
    public function index()
    {
        $penyewa = Penyewa::findOrFail(session('user_id'));

        return view('profil_penyewa', compact('penyewa'));
    }

    // Memperbarui data profil penyewa
    public function update(Request $request)
    {
        $penyewa = Penyewa::findOrFail(session('user_id'));

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                Rule::unique('penyewas', 'username')->ignore($penyewa->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('penyewas', 'email')->ignore($penyewa->id),
            ],

            'nomor_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ]);

        $penyewa->update([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
        ]);

        // Perbarui informasi pada session
        session([
            'user_name' => $penyewa->nama_lengkap,
            'user_email' => $penyewa->email,
        ]);

        return redirect('/penyewa/profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // Memperbarui password penyewa
    public function updatePassword(Request $request)
    {
        $penyewa = Penyewa::findOrFail(session('user_id'));

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:8|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
        ]);

        if (!Hash::check($request->password_lama, $penyewa->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama yang dimasukkan salah.',
            ]);
        }

        $penyewa->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect('/penyewa/profil')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
