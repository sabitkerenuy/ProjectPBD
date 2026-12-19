<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $sesi = session('user');

        if (!$sesi) {
            return redirect()->guest(route('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = DB::select(
            'SELECT u.iduser, u.username, u.idrole, r.nama_role
             FROM `user` u JOIN role r ON r.idrole = u.idrole
             WHERE u.iduser = ?',
            [$sesi['iduser']]
        )[0] ?? null;

        if (!$user) {   // akun sudah dihapus admin
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->with('error', 'Akun tidak ditemukan. Silakan login ulang.');
        }

        session(['user' => [
            'iduser'    => (int) $user->iduser,
            'username'  => $user->username,
            'idrole'    => (int) $user->idrole,
            'nama_role' => $user->nama_role,
        ]]);

        return $next($request);
    }
}
