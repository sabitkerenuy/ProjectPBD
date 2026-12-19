<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $data = DB::select('SELECT * FROM V_ROLE ORDER BY `NO`');

        return view('role.index', compact('data'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(Request $request)
    {
        $v = $request->validate(
            ['nama_role' => 'required|string|max:100|unique:role,nama_role'],
            [
                'nama_role.required' => 'Nama role wajib diisi.',
                'nama_role.max'      => 'Nama role maksimal 100 karakter.',
                'nama_role.unique'   => 'Nama role sudah ada.',
            ]
        );

        DB::insert('INSERT INTO role (nama_role) VALUES (?)', [$v['nama_role']]);

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->cari($id);

        return view('role.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $this->cari($id);

        // unique, tapi abaikan baris yang sedang diubah
        $v = $request->validate(
            ['nama_role' => 'required|string|max:100|unique:role,nama_role,' . $id . ',idrole'],
            [
                'nama_role.required' => 'Nama role wajib diisi.',
                'nama_role.max'      => 'Nama role maksimal 100 karakter.',
                'nama_role.unique'   => 'Nama role sudah ada.',
            ]
        );

        DB::update('UPDATE role SET nama_role = ? WHERE idrole = ?', [$v['nama_role'], $id]);

        return redirect()->route('role.index')
            ->with('success', "Role {$v['nama_role']} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $row = $this->cari($id);

        // role bawaan dipakai matriks hak akses di config/akses.php
        if ((int) $id <= 5) {
            return back()->with('error',
                'Role bawaan (ID 1 sampai 5) dipakai matriks hak akses dan tidak boleh dihapus.');
        }

        $relasi = cek_relasi(['User' => ['user', 'idrole']], $id);

        if ($relasi) {
            return back()->with('error', pesan_relasi("Role {$row->nama_role}", $relasi));
        }

        DB::delete('DELETE FROM role WHERE idrole = ?', [$id]);

        return redirect()->route('role.index')
            ->with('success', "Role {$row->nama_role} berhasil dihapus.");
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM role WHERE idrole = ?', [$id])[0] ?? abort(404);
    }
}
