<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Periksa apakah pengguna sudah login
        if (!$request->session()->has('role')) {
            return redirect('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Periksa kesesuaian role pengguna
        if (!in_array($request->session()->get('role'), $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
