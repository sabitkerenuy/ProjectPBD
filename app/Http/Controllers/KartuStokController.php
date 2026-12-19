<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $filter = (int) $request->query('barang');

        // ringkasan stok sekarang, dari view milikmu
        $ringkasan = DB::select(
            'SELECT * FROM V_STOK_BARANG WHERE Status = 1 ORDER BY `Nama Merchandise`'
        );

        // riwayat; kalau barang dipilih, hanya barang itu
        $sql = 'SELECT * FROM V_KARTU_STOK';

        $bind = [];

        if ($filter) {
            $sql .= ' WHERE Barang = ?';
            $bind[] = $filter;
        }

        $data = DB::select($sql . ' ORDER BY `NO` DESC LIMIT 200', $bind);

        return view('kartustok.index', [
            'ringkasan' => $ringkasan,
            'data'      => $data,
            'filter'    => $filter,
            'barang'    => $this->dataBarang(),
        ]);
    }

    public function create()
    {
        return view('kartustok.create', ['barang' => $this->dataBarang()]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'idbarang' => ['required', Rule::exists('barang', 'idbarang')],
            'arah'     => 'required|in:masuk,keluar',
            'jumlah'   => 'required|integer|min:1',
        ], $this->pesan());

        [$masuk, $keluar] = $v['arah'] === 'masuk' ? [$v['jumlah'], 0] : [0, $v['jumlah']];

        try {
            DB::transaction(function () use ($v, $masuk, $keluar) {
                $stok = (int) DB::select('SELECT stokBarangSaatIni(?) AS stok', [$v['idbarang']])[0]->stok;

                if ($keluar > $stok) {
                    throw new \DomainException("Stok saat ini hanya $stok, tidak bisa dikurangi $keluar.");
                }

                // jenis K = Koreksi; idtransaksi 0 karena tidak berasal dari transaksi lain
                DB::insert(
                    "INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
                     VALUES ('K', ?, ?, ?, 0, ?)",
                    [$masuk, $keluar, $stok + $masuk - $keluar, $v['idbarang']]
                );
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('kartu-stok.index', ['barang' => $v['idbarang']])
            ->with('success', 'Koreksi stok tersimpan.');
    }

    public function edit($id)
    {
        $row = $this->cariKoreksi($id);

        return view('kartustok.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $row = $this->cariKoreksi($id);

        $v = $request->validate([
            'arah'   => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
        ], $this->pesan());

        [$masuk, $keluar] = $v['arah'] === 'masuk' ? [$v['jumlah'], 0] : [0, $v['jumlah']];

        try {
            // Satu transaksi (syarat 5): kalau saldo jadi minus, perubahan dibatalkan dan baris lama utuh.
            DB::transaction(function () use ($id, $row, $masuk, $keluar) {
                DB::update(
                    'UPDATE kartu_stok SET masuk = ?, keluar = ? WHERE idkartu_stok = ?',
                    [$masuk, $keluar, $id]
                );

                hitung_ulang_stok([$row->idbarang]);
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('kartu-stok.index', ['barang' => $row->idbarang])
            ->with('success', 'Koreksi stok berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $row = $this->cariKoreksi($id);

        // Baris Koreksi tidak dipakai tabel lain. Menghapusnya mengembalikan saldo ke keadaan sebelum koreksi.
        try {
            DB::transaction(function () use ($id, $row) {
                DB::delete('DELETE FROM kartu_stok WHERE idkartu_stok = ?', [$id]);
                hitung_ulang_stok([$row->idbarang]);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('kartu-stok.index', ['barang' => $row->idbarang])
            ->with('success', 'Koreksi stok dihapus.');
    }

    // ---------- bantu ----------

    // Hanya baris jenis K yang boleh diubah atau dihapus dari halaman ini.
    private function cariKoreksi($id)
    {
        $row = DB::select(
            'SELECT k.idkartu_stok, k.jenis_transaksi, k.masuk, k.keluar, k.idbarang, b.nama
             FROM kartu_stok k JOIN barang b ON b.idbarang = k.idbarang
             WHERE k.idkartu_stok = ?',
            [$id]
        )[0] ?? abort(404);

        abort_unless($row->jenis_transaksi === 'K', 403,
            'Baris ini dibuat otomatis oleh transaksi. Ubah lewat transaksinya, bukan dari kartu stok.');

        return $row;
    }

    private function dataBarang(): array
    {
        return DB::select('SELECT idbarang AS id, nama FROM barang ORDER BY nama');
    }

    private function pesan(): array
    {
        return [
            'idbarang.required' => 'Barang wajib dipilih.',
            'arah.required'     => 'Pilih tambah atau kurangi stok.',
            'jumlah.required'   => 'Jumlah wajib diisi.',
            'jumlah.integer'    => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min'        => 'Jumlah minimal 1.',
        ];
    }
}
