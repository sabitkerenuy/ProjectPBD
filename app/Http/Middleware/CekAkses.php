<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAkses
{
    public function handle(Request $request, Closure $next, string $modul, string $aksi = 'lihat'): Response
    {
        if (bisa($modul, $aksi)) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Role Anda tidak boleh membuka halaman ini.');
    }
}
