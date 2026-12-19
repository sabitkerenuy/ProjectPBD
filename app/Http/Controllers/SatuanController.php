<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        $data = DB::select('SELECT * FROM V_SATUAN ORDER BY `NO`');

        return view('satuan.index', compact('data'));
    }

    public function create()
    {
        return view('satuan.create');
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'nama_satuan' => 'required|string|max:45|unique:satuan,nama_satuan',
        ], [
            'nama_satuan.required' => 'Nama satuan wajib diisi.',
            'nama_satuan.max'      => 'Nama satuan maksimal 45 karakter.',
            'nama_satuan.unique'   => 'Nama satuan sudah ada.',
        ]);

        DB::insert(
            'INSERT INTO satuan (nama_satuan, status) VALUES (?, 1)',
            [$v['nama_satuan']]
        );

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->cari($id);

        return view('satuan.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $this->cari($id);

        $v = $request->validate([
            // unique, tapi abaikan baris yang sedang diubah
            'nama_satuan' => 'required|string|max:45|unique:satuan,nama_satuan,' . $id . ',idsatuan',
            'status'      => 'required|in:0,1',
        ], [
            'nama_satuan.required' => 'Nama satuan wajib diisi.',
            'nama_satuan.unique'   => 'Nama satuan sudah ada.',
        ]);

        DB::update(
            'UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?',
            [$v['nama_satuan'], $v['status'], $id]
        );

        return redirect()->route('satuan.index')
            ->with('success', "Satuan {$v['nama_satuan']} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $row = $this->cari($id);

        // Syarat 7: cek dulu apakah masih dipakai tabel lain
        $relasi = cek_relasi(['Barang' => ['barang', 'idsatuan']], $id);

        if ($relasi) {
            return back()->with('error', pesan_relasi(
                "Satuan {$row->nama_satuan}",
                $relasi,
                'Kalau tidak ingin dipakai lagi, ubah statusnya menjadi Nonaktif.'
            ));
        }

        DB::delete('DELETE FROM satuan WHERE idsatuan = ?', [$id]);

        return redirect()->route('satuan.index')
            ->with('success', "Satuan {$row->nama_satuan} berhasil dihapus.");
    }

    // Ambil satu baris, atau tampilkan 404
    private function cari($id)
    {
        return DB::select('SELECT * FROM satuan WHERE idsatuan = ?', [$id])[0] ?? abort(404);
    }
}
