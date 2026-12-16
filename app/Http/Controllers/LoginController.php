<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Penyewa;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        // Validasi email dan password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Periksa akun Admin
        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            $request->session()->regenerate();

            $request->session()->put([
                'user_id' => $admin->id,
                'user_name' => $admin->nama,
                'user_email' => $admin->email,
                'role' => 'admin',
            ]);

            return redirect('/admin')
                ->with('success', 'Selamat datang di Dashboard Admin!');
        }

        // Periksa akun Penyewa
        $penyewa = Penyewa::where('email', $request->email)->first();

        if ($penyewa && Hash::check($request->password, $penyewa->password)) {

            $request->session()->regenerate();

            $request->session()->put([
                'user_id' => $penyewa->id,
                'user_name' => $penyewa->nama_lengkap,
                'user_email' => $penyewa->email,
                'role' => 'penyewa',
            ]);

            return redirect('/penyewa/beranda')
                ->with('success', 'Selamat datang!');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ]);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Anda berhasil keluar.');
    }
}
