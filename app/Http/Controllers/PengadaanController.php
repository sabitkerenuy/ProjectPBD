<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $data = DB::select('SELECT * FROM V_PENGADAAN ORDER BY `NO` DESC');

        return view('pengadaan.index', compact('data'));
    }

    public function show($id)
    {
        $p = DB::select(
            'SELECT `NO` AS id, Tanggal AS tanggal, Status AS status, KodeStatus AS kode,
                    Subtotal AS subtotal, PPN AS ppn, Total AS total, PJ AS pj, Vendor AS vendor
             FROM V_PENGADAAN WHERE `NO` = ?',
            [$id]
        )[0] ?? abort(404);

        // jumlah yang sudah diterima per barang ikut ditampilkan
        $item = DB::select(
            'SELECT d.`Nama Merchandise` AS nama, d.Harga AS harga, d.Jumlah AS jumlah,
                    d.Subtotal AS subtotal,
                    COALESCE((SELECT SUM(dt.jumlah_terima)
                              FROM detail_penerimaan dt
                              JOIN penerimaan pn ON pn.idpenerimaan = dt.idpenerimaan
                              WHERE pn.idpengadaan = d.`NO PENGADAAN`
                                AND dt.barang_idbarang = d.IdBarang), 0) AS diterima
             FROM V_DETAIL_PENGADAAN d
             WHERE d.`NO PENGADAAN` = ?
             ORDER BY d.`NO`',
            [$id]
        );

        $penerimaan = DB::select(
            'SELECT `NO` AS id, Tanggal AS tanggal, PJ AS pj
             FROM V_PENERIMAAN WHERE Pengadaan = ? ORDER BY `NO`',
            [$id]
        );

        return view('pengadaan.show', compact('p', 'item', 'penerimaan'));
    }

    public function create()
    {
        return view('pengadaan.create', $this->dataForm());
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->aturan(), $this->pesan());

        $id = DB::transaction(function () use ($v) {
            $item    = array_values($v['items']);
            $pertama = array_shift($item);

            // 1) header + item pertama. ID baru kembali lewat variabel OUT @id_baru
            DB::statement('CALL tambahPengadaan(?, ?, ?, ?, ?, @id_baru)', [
                auth_user('iduser'), $v['idvendor'],
                $pertama['harga'], $pertama['jumlah'], $pertama['idbarang'],
            ]);
            $idPengadaan = (int) DB::select('SELECT @id_baru AS id')[0]->id;

            // 2) item kedua dan seterusnya
            foreach ($item as $i) {
                DB::statement('CALL tambahDetailPengadaan(?, ?, ?, ?)', [
                    $i['harga'], $i['jumlah'], $i['idbarang'], $idPengadaan,
                ]);
            }

            return $idPengadaan;
        });

        return redirect()->route('pengadaan.show', $id)
            ->with('success', "Pengadaan #$id berhasil dibuat.");
    }

    public function edit($id)
    {
        $p = $this->cari($id);

        if ($p->status !== 'P') {
            return redirect()->route('pengadaan.show', $id)
                ->with('error', 'Pengadaan yang sudah diterima (sebagian atau selesai) tidak bisa diubah.');
        }

        $items = DB::select(
            'SELECT idbarang, jumlah, harga_satuan AS harga
             FROM detail_pengadaan WHERE idpengadaan = ? ORDER BY iddetail_pengadaan',
            [$id]
        );

        return view('pengadaan.edit', $this->dataForm() + ['p' => $p, 'items' => $items]);
    }

    public function update(Request $request, $id)
    {
        $p = $this->cari($id);

        if ($p->status !== 'P') {
            return redirect()->route('pengadaan.show', $id)
                ->with('error', 'Pengadaan yang sudah diterima (sebagian atau selesai) tidak bisa diubah.');
        }

        $v = $request->validate($this->aturan(), $this->pesan());

        // Satu transaksi (syarat 5): kalau ada langkah yang gagal, data lama tetap utuh.
        DB::transaction(function () use ($v, $id) {
            DB::update(
                'UPDATE pengadaan SET vendor_idvendor = ? WHERE idpengadaan = ?',
                [$v['idvendor'], $id]
            );
            DB::delete('DELETE FROM detail_pengadaan WHERE idpengadaan = ?', [$id]);

            foreach (array_values($v['items']) as $i) {
                // prosedur ini juga menghitung ulang subtotal, PPN, dan total di header
                DB::statement('CALL tambahDetailPengadaan(?, ?, ?, ?)', [
                    $i['harga'], $i['jumlah'], $i['idbarang'], $id,
                ]);
            }
        });

        return redirect()->route('pengadaan.show', $id)
            ->with('success', "Pengadaan #$id berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $p = $this->cari($id);

        $relasi = cek_relasi(['Penerimaan' => ['penerimaan', 'idpengadaan']], $id);

        if ($relasi) {
            return back()->with('error', pesan_relasi("Pengadaan #$id", $relasi));
        }
        if ($p->status !== 'P') {
            return back()->with('error', "Pengadaan #$id sudah diproses dan tidak bisa dihapus.");
        }

        // rincian barangnya ikut terhapus (ON DELETE CASCADE); itu memang maksudnya
        DB::delete('DELETE FROM pengadaan WHERE idpengadaan = ?', [$id]);

        return redirect()->route('pengadaan.index')
            ->with('success', "Pengadaan #$id berhasil dihapus.");
    }

    // ---------- bantu ----------
    private function dataForm(): array
    {
        return [
            'vendor' => DB::select(
                'SELECT `NO` AS id, Vendor AS nama FROM V_AKTIF_VENDOR ORDER BY Vendor'
            ),
            'barang' => DB::select(
                'SELECT `NO` AS id, `Nama Merchandise` AS nama, Harga AS harga
                 FROM V_AKTIF_BARANG ORDER BY `Nama Merchandise`'
            ),
        ];
    }

    private function aturan(): array
    {
        return [
            'idvendor'         => 'required|exists:vendor,idvendor',
            'items'            => 'required|array|min:1',
            'items.*.idbarang' => 'required|exists:barang,idbarang|distinct',
            'items.*.jumlah'   => 'required|integer|min:1',
            'items.*.harga'    => 'required|integer|min:0',
        ];
    }

    private function pesan(): array
    {
        return [
            'idvendor.required'         => 'Vendor wajib dipilih.',
            'items.required'            => 'Tambahkan minimal satu barang.',
            'items.*.idbarang.required' => 'Pilih barang pada setiap baris.',
            'items.*.idbarang.distinct' => 'Barang yang sama tidak boleh dipilih dua kali.',
            'items.*.jumlah.required'   => 'Jumlah wajib diisi.',
            'items.*.jumlah.min'        => 'Jumlah minimal 1.',
            'items.*.harga.required'    => 'Harga satuan wajib diisi.',
        ];
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM pengadaan WHERE idpengadaan = ?', [$id])[0] ?? abort(404);
    }
}
