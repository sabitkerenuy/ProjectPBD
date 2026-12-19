<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $akun = DB::select(
            'SELECT u.iduser, u.username, r.nama_role
             FROM `user` u JOIN role r ON r.idrole = u.idrole
             WHERE u.iduser = ?',
            [auth_user('iduser')]
        )[0];

        return view('profil.index', compact('akun'));
    }

    public function update(Request $request)
    {
        $id = auth_user('iduser');

        $data = $request->validate([
            // unique, tapi abaikan baris milik sendiri (Modul 10 Kegiatan 14)
            'username'          => 'required|string|min:3|max:45|unique:user,username,' . $id . ',iduser',
            'password_baru'     => 'nullable|string|min:6|confirmed',
            'password_sekarang' => 'required|string',
        ], [
            'username.required'          => 'Username wajib diisi.',
            'username.min'               => 'Username minimal 3 karakter.',
            'username.unique'            => 'Username sudah dipakai orang lain.',
            'password_baru.min'          => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed'    => 'Konfirmasi password baru tidak sama.',
            'password_sekarang.required' => 'Password saat ini wajib diisi.',
        ]);

        $akun = DB::select('SELECT password FROM `user` WHERE iduser = ?', [$id])[0];

        if (!Hash::check($data['password_sekarang'], $akun->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['password_sekarang' => 'Password saat ini salah.']);
        }

        if (!empty($data['password_baru'])) {
            DB::update(
                'UPDATE `user` SET username = ?, password = ? WHERE iduser = ?',
                [$data['username'], Hash::make($data['password_baru']), $id]
            );
        } else {
            // password dibiarkan seperti semula
            DB::update(
                'UPDATE `user` SET username = ? WHERE iduser = ?',
                [$data['username'], $id]
            );
        }

        return redirect('/profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
