<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $data = DB::select('SELECT * FROM V_BARANG ORDER BY `NO`');

        return view('barang.index', compact('data'));
    }

    public function create()
    {
        // dropdown hanya berisi satuan aktif (view V_AKTIF_SATUAN)
        $satuan = DB::select(
            'SELECT `NO` AS id, `Tipe Satuan` AS nama FROM V_AKTIF_SATUAN ORDER BY `NO`'
        );

        return view('barang.create', compact('satuan'));
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->aturan(), $this->pesan());

        DB::insert(
            'INSERT INTO barang (jenis, nama, status, harga, idsatuan) VALUES (?, ?, 1, ?, ?)',
            [$v['kategori'], $v['nama'], $v['harga'], $v['satuan']]
        );

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->cari($id);

        // satuan aktif + satuan yang sedang dipakai barang ini (walau sudah nonaktif)
        $satuan = DB::select(
            'SELECT idsatuan AS id, nama_satuan AS nama FROM satuan
             WHERE status = 1 OR idsatuan = ? ORDER BY idsatuan',
            [$row->idsatuan]
        );

        return view('barang.edit', compact('row', 'satuan'));
    }

    public function update(Request $request, $id)
    {
        $this->cari($id);

        $v = $request->validate(
            $this->aturan() + ['status' => 'required|in:0,1'],
            $this->pesan()
        );

        DB::update(
            'UPDATE barang
             SET jenis = ?, nama = ?, harga = ?, idsatuan = ?, status = ?
             WHERE idbarang = ?',
            [$v['kategori'], $v['nama'], $v['harga'], $v['satuan'], $v['status'], $id]
        );

        return redirect()->route('barang.index')
            ->with('success', "Barang {$v['nama']} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $row = $this->cari($id);

        $relasi = cek_relasi([
            'Detail pengadaan'  => ['detail_pengadaan', 'idbarang'],
            'Detail penerimaan' => ['detail_penerimaan', 'barang_idbarang'],
            'Detail penjualan'  => ['detail_penjualan', 'idbarang'],
            'Baris kartu stok'  => ['kartu_stok', 'idbarang'],
        ], $id);

        if ($relasi) {
            return back()->with('error', pesan_relasi(
                "Barang {$row->nama}",
                $relasi,
                'Ubah statusnya menjadi Nonaktif supaya tidak muncul di transaksi baru.'
            ));
        }

        DB::delete('DELETE FROM barang WHERE idbarang = ?', [$id]);

        return redirect()->route('barang.index')
            ->with('success', "Barang {$row->nama} berhasil dihapus.");
    }

    // ---------- bantu ----------
    private function aturan(): array
    {
        return [
            'nama'     => 'required|string|max:45',
            'kategori' => 'required|in:' . implode(',', array_keys(config('toko.kategori'))),
            'harga'    => 'required|integer|min:0',
            'satuan'   => 'required|exists:satuan,idsatuan',
        ];
    }

    private function pesan(): array
    {
        return [
            'nama.required'     => 'Nama merchandise wajib diisi.',
            'nama.max'          => 'Nama maksimal 45 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in'       => 'Kategori tidak valid.',
            'harga.required'    => 'Harga wajib diisi.',
            'harga.integer'     => 'Harga harus berupa angka bulat.',
            'harga.min'         => 'Harga tidak boleh negatif.',
            'satuan.required'   => 'Satuan wajib dipilih.',
            'satuan.exists'     => 'Satuan tidak valid.',
        ];
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM barang WHERE idbarang = ?', [$id])[0] ?? abort(404);
    }
}
