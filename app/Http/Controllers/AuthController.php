<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ---------- LOGIN ----------
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = DB::select(
            'SELECT u.iduser, u.username, u.password, u.idrole, r.nama_role
             FROM `user` u JOIN role r ON r.idrole = u.idrole
             WHERE u.username = ?
             LIMIT 1',
            [$data['username']]
        )[0] ?? null;

        // pesan sama untuk "username tidak ada" dan "password salah"
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();   // cegah session fixation
        session(['user' => [
            'iduser'    => (int) $user->iduser,
            'username'  => $user->username,
            'idrole'    => (int) $user->idrole,
            'nama_role' => $user->nama_role,
        ]]);

        return redirect()->intended('/dashboard')
            ->with('success', "Selamat datang, {$user->username}!");
    }

    // ---------- REGISTER ----------
    public function formRegister()
    {
        $roles = DB::select('SELECT idrole, nama_role FROM role ORDER BY idrole');

        return view('auth.register', compact('roles'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|min:3|max:45|unique:user,username',
            'password' => 'required|string|min:6|confirmed',
            'idrole'   => 'required|exists:role,idrole',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min'      => 'Username minimal 3 karakter.',
            'username.unique'   => 'Username sudah dipakai.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak sama.',
            'idrole.required'   => 'Role wajib dipilih.',
            'idrole.exists'     => 'Role tidak valid.',
        ]);

        DB::insert(
            'INSERT INTO `user` (username, password, idrole) VALUES (?, ?, ?)',
            [$data['username'], Hash::make($data['password']), $data['idrole']]
        );

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    // ---------- LOGOUT ----------
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
