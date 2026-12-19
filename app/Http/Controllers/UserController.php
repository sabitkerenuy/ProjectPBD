<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = DB::select(
            'SELECT u.iduser AS id, u.username, u.idrole, r.nama_role AS role
             FROM `user` u JOIN role r ON r.idrole = u.idrole
             ORDER BY u.idrole, u.username'
        );

        return view('user.index', compact('data'));
    }

    public function create()
    {
        return view('user.create', ['roles' => $this->roleBoleh()]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'username' => 'required|string|min:3|max:45|unique:user,username',
            'password' => 'required|string|min:6|confirmed',
            'idrole'   => 'required|exists:role,idrole',
        ], $this->pesan());

        abort_unless(bisa_kelola_user((int) $v['idrole']), 403,
            'Anda tidak boleh membuat akun dengan role tersebut.');

        DB::insert(
            'INSERT INTO `user` (username, password, idrole) VALUES (?, ?, ?)',
            [$v['username'], Hash::make($v['password']), $v['idrole']]
        );

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->cari($id);

        abort_unless(bisa_kelola_user((int) $row->idrole), 403,
            'Anda tidak boleh mengubah akun ini.');

        return view('user.edit', ['row' => $row, 'roles' => $this->roleBoleh()]);
    }

    public function update(Request $request, $id)
    {
        $row = $this->cari($id);

        abort_unless(bisa_kelola_user((int) $row->idrole), 403,
            'Anda tidak boleh mengubah akun ini.');

        $v = $request->validate([
            'username' => 'required|string|min:3|max:45|unique:user,username,' . $id . ',iduser',
            'password' => 'nullable|string|min:6|confirmed', // kosong = password tidak diganti
            'idrole'   => 'required|exists:role,idrole',
        ], $this->pesan());

        abort_unless(bisa_kelola_user((int) $v['idrole']), 403,
            'Anda tidak boleh memberi role tersebut.');

        if (!empty($v['password'])) {
            DB::update(
                'UPDATE `user` SET username = ?, idrole = ?, password = ? WHERE iduser = ?',
                [$v['username'], $v['idrole'], Hash::make($v['password']), $id]
            );
        } else {
            DB::update(
                'UPDATE `user` SET username = ?, idrole = ? WHERE iduser = ?',
                [$v['username'], $v['idrole'], $id]
            );
        }

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $row = $this->cari($id);

        abort_unless(bisa_kelola_user((int) $row->idrole), 403,
            'Anda tidak boleh menghapus akun ini.');

        if ((int) $id === auth_user('iduser')) {
            return back()->with('error', 'Akun yang sedang Anda pakai tidak bisa dihapus.');
        }

        $relasi = cek_relasi([
            'Margin penjualan' => ['margin_penjualan', 'iduser'],
            'Pengadaan'        => ['pengadaan', 'user_iduser'],
            'Penerimaan'       => ['penerimaan', 'iduser'],
            'Penjualan'        => ['penjualan', 'iduser'],
        ], $id);

        if ($relasi) {
            return back()->with('error', pesan_relasi("User {$row->username}", $relasi));
        }

        DB::delete('DELETE FROM `user` WHERE iduser = ?', [$id]);

        return redirect()->route('user.index')
            ->with('success', "User {$row->username} berhasil dihapus.");
    }

    // ---------- bantu ----------

    // Dropdown role: Admin boleh semua, Manager hanya role 3 ke atas
    private function roleBoleh(): array
    {
        $min = auth_user('idrole') === 1 ? 1 : 3;

        return DB::select(
            'SELECT idrole, nama_role FROM role WHERE idrole >= ? ORDER BY idrole',
            [$min]
        );
    }

    private function pesan(): array
    {
        return [
            'username.required'  => 'Username wajib diisi.',
            'username.min'       => 'Username minimal 3 karakter.',
            'username.unique'    => 'Username sudah dipakai.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'idrole.required'    => 'Role wajib dipilih.',
        ];
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM `user` WHERE iduser = ?', [$id])[0] ?? abort(404);
    }
}
