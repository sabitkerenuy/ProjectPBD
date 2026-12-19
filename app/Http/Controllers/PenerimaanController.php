<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenerimaanController extends Controller
{
    // Barang dalam satu pengadaan: dipesan, dan berapa yang sudah diterima.
    // Binding: [id penerimaan yang dikecualikan (0 saat tambah), id pengadaan]
    private const SQL_SISA = <<<'SQL'
        SELECT dp.idbarang, b.nama, dp.harga_satuan AS harga, dp.jumlah AS dipesan,
               COALESCE((SELECT SUM(dt.jumlah_terima)
                         FROM detail_penerimaan dt
                         JOIN penerimaan pn ON pn.idpenerimaan = dt.idpenerimaan
                         WHERE pn.idpengadaan = dp.idpengadaan
                           AND dt.barang_idbarang = dp.idbarang
                           AND pn.idpenerimaan <> ?), 0) AS diterima
        FROM detail_pengadaan dp
        JOIN barang b ON b.idbarang = dp.idbarang
        WHERE dp.idpengadaan = ?
        ORDER BY dp.iddetail_pengadaan
        SQL;

    public function index()
    {
        $data = DB::select(
            'SELECT v.*,
                    COALESCE((SELECT SUM(d.sub_total_terima) FROM detail_penerimaan d
                            WHERE d.idpenerimaan = v.`NO`), 0) AS nilai
            FROM V_PENERIMAAN v
            ORDER BY v.`NO` DESC'
        );

        return view('penerimaan.index', compact('data'));
    }

    public function show($id)
    {
        $p = DB::select(
            'SELECT `NO` AS id, Tanggal AS tanggal, Pengadaan AS pengadaan, PJ AS pj
             FROM V_PENERIMAAN WHERE `NO` = ?',
            [$id]
        )[0] ?? abort(404);

        $item = DB::select(
            'SELECT `Nama Merchandise` AS nama, `Jumlah Terima` AS jumlah,
                    `Harga Satuan` AS harga, Subtotal AS subtotal
             FROM V_DETAIL_PENERIMAAN WHERE Penerimaan = ? ORDER BY `NO`',
            [$id]
        );

        return view('penerimaan.show', compact('p', 'item'));
    }

    // Langkah 1 (tanpa ?pengadaan=): pilih pengadaan. Langkah 2 (dengan ?pengadaan=ID): isi jumlah.
    public function create(Request $request)
    {
        $idpengadaan = (int) $request->query('pengadaan');

        if (!$idpengadaan) {
            $menunggu = DB::select(
                "SELECT `NO` AS id, Tanggal AS tanggal, Vendor AS vendor, Status AS status
                 FROM V_PENGADAAN WHERE KodeStatus IN ('P', 'S') ORDER BY `NO`"
            );

            return view('penerimaan.pilih', compact('menunggu'));
        }

        $pengadaan = $this->cariPengadaan($idpengadaan);

        if ($pengadaan->status === 'D') {
            return redirect()->route('penerimaan.create')
                ->with('error', "Pengadaan #$idpengadaan sudah diterima lengkap.");
        }

        $sisa = DB::select(self::SQL_SISA, [0, $idpengadaan]);

        return view('penerimaan.create', compact('pengadaan', 'sisa'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'idpengadaan' => 'required|exists:pengadaan,idpengadaan',
            'jumlah'      => 'required|array',
            'jumlah.*'    => 'nullable|integer|min:0',
        ], $this->pesan());

        $p = $this->cariPengadaan($v['idpengadaan']);

        if ($p->status === 'D') {
            return back()->with('error', "Pengadaan #{$p->idpengadaan} sudah diterima lengkap.");
        }

        $baris = $this->kumpulBaris($request, (int) $p->idpengadaan);

        $id = DB::transaction(function () use ($baris, $p) {
            $pertama = array_shift($baris);

            // header + item pertama. Prosedur ini tidak mengembalikan ID, jadi ID header
            // dibaca dari detail yang barusan dibuat (LAST_INSERT_ID = ID detail terakhir).
            DB::statement('CALL tambahPenerimaan(?, ?, ?, ?, ?)', [
                auth_user('iduser'), $p->idpengadaan,
                $pertama['harga'], $pertama['jumlah'], $pertama['idbarang'],
            ]);

            $idPenerimaan = (int) DB::select(
                'SELECT idpenerimaan FROM detail_penerimaan WHERE iddetail_penerimaan = LAST_INSERT_ID()'
            )[0]->idpenerimaan;

            foreach ($baris as $b) {
                DB::statement('CALL tambahDetailPenerimaan(?, ?, ?, ?)', [
                    $b['harga'], $b['jumlah'], $b['idbarang'], $idPenerimaan,
                ]);
            }

            return $idPenerimaan;
        });

        return redirect()->route('penerimaan.show', $id)
            ->with('success', "Penerimaan #$id tersimpan. Stok dan status pengadaan sudah diperbarui.");
    }

    public function edit($id)
    {
        $p = $this->cari($id);

        $sisa = DB::select(self::SQL_SISA, [$id, $p->idpengadaan]);

        // jumlah yang tersimpan sekarang, untuk mengisi form (syarat 5)
        $lama = [];
        foreach (DB::select(
            'SELECT barang_idbarang AS idbarang, jumlah_terima AS jumlah
             FROM detail_penerimaan WHERE idpenerimaan = ?',
            [$id]
        ) as $d) {
            $lama[$d->idbarang] = $d->jumlah;
        }

        return view('penerimaan.edit', compact('p', 'sisa', 'lama'));
    }

    public function update(Request $request, $id)
    {
        $p = $this->cari($id);

        $request->validate([
            'jumlah'   => 'required|array',
            'jumlah.*' => 'nullable|integer|min:0',
        ], $this->pesan());

        $baris = $this->kumpulBaris($request, (int) $p->idpengadaan, (int) $id);

        try {
            // Satu transaksi (syarat 5): kalau satu langkah gagal, data lama tetap utuh.
            DB::transaction(function () use ($id, $p, $baris) {
                $lama = [];   // idbarang => iddetail_penerimaan yang sudah tersimpan
                foreach (DB::select(
                    'SELECT iddetail_penerimaan AS id, barang_idbarang AS idbarang
                     FROM detail_penerimaan WHERE idpenerimaan = ?',
                    [$id]
                ) as $d) {
                    $lama[$d->idbarang] = $d->id;
                }

                $baru = [];   // idbarang => baris dari form
                foreach ($baris as $b) {
                    $baru[$b['idbarang']] = $b;
                }

                // 1) baris yang sudah ada: ubah jumlahnya, atau hapus kalau dikosongkan
                foreach ($lama as $idbarang => $iddetail) {
                    if (isset($baru[$idbarang])) {
                        $jumlah = $baru[$idbarang]['jumlah'];

                        DB::update(
                            'UPDATE detail_penerimaan
                             SET jumlah_terima = ?, sub_total_terima = hitungSubtotal(?, harga_satuan_terima)
                             WHERE iddetail_penerimaan = ?',
                            [$jumlah, $jumlah, $iddetail]
                        );
                        DB::update(
                            "UPDATE kartu_stok SET masuk = ? WHERE jenis_transaksi = 'P' AND idtransaksi = ?",
                            [$jumlah, $iddetail]
                        );
                    } else {
                        DB::delete(
                            "DELETE FROM kartu_stok WHERE jenis_transaksi = 'P' AND idtransaksi = ?",
                            [$iddetail]
                        );
                        DB::delete('DELETE FROM detail_penerimaan WHERE iddetail_penerimaan = ?', [$iddetail]);
                    }
                }

                // 2) barang yang baru diisi: lewat prosedur (trigger menambah kartu stok)
                foreach ($baru as $idbarang => $b) {
                    if (!isset($lama[$idbarang])) {
                        DB::statement('CALL tambahDetailPenerimaan(?, ?, ?, ?)', [
                            $b['harga'], $b['jumlah'], $idbarang, $id,
                        ]);
                    }
                }

                // 3) saldo stok dan status pengadaan dihitung ulang
                hitung_ulang_stok(array_keys($lama + $baru));
                DB::statement('CALL hitungStatusPengadaan(?)', [$p->idpengadaan]);
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penerimaan.show', $id)
            ->with('success', "Penerimaan #$id berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $p = $this->cari($id);

        // Penerimaan tidak punya tabel anak lain: rincian ikut terhapus bersama headernya,
        // dan dialog konfirmasi di halaman daftar sudah menyebutnya.
        try {
            DB::transaction(function () use ($id, $p) {
                $barang = array_column(DB::select(
                    'SELECT DISTINCT barang_idbarang AS idbarang FROM detail_penerimaan WHERE idpenerimaan = ?',
                    [$id]
                ), 'idbarang');

                // baris kartu stok milik rincian ini dibuang dulu, lalu headernya (rincian ikut terhapus)
                DB::delete(
                    "DELETE FROM kartu_stok
                     WHERE jenis_transaksi = 'P'
                       AND idtransaksi IN (SELECT iddetail_penerimaan
                                           FROM detail_penerimaan WHERE idpenerimaan = ?)",
                    [$id]
                );
                DB::delete('DELETE FROM penerimaan WHERE idpenerimaan = ?', [$id]);

                hitung_ulang_stok($barang);
                DB::statement('CALL hitungStatusPengadaan(?)', [$p->idpengadaan]);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('penerimaan.index')
            ->with('success', "Penerimaan #$id dihapus. Stok dan status pengadaan dikembalikan.");
    }

    // ---------- bantu ----------

    // Baca isian form menjadi daftar [idbarang, harga, jumlah]. Harga dari database, bukan dari form.
    // Melempar ValidationException (kembali ke form dengan isian tetap) kalau ada yang salah.
    private function kumpulBaris(Request $request, int $idpengadaan, int $kecuali = 0): array
    {
        $baris = [];

        foreach (DB::select(self::SQL_SISA, [$kecuali, $idpengadaan]) as $s) {
            $jumlah = (int) $request->input("jumlah.{$s->idbarang}", 0);
            $batas  = (int) $s->dipesan - (int) $s->diterima;

            if ($jumlah > $batas) {
                throw ValidationException::withMessages([
                    'jumlah' => "{$s->nama}: jumlah terima $jumlah melebihi sisa pesanan ($batas).",
                ]);
            }

            if ($jumlah > 0) {
                $baris[] = ['idbarang' => $s->idbarang, 'harga' => $s->harga, 'jumlah' => $jumlah];
            }
        }

        if (!$baris) {
            throw ValidationException::withMessages([
                'jumlah' => 'Isi jumlah diterima untuk minimal satu barang.',
            ]);
        }

        return $baris;
    }

    private function pesan(): array
    {
        return [
            'idpengadaan.required' => 'Pengadaan belum dipilih.',
            'idpengadaan.exists'   => 'Pengadaan tidak ditemukan.',
            'jumlah.required'      => 'Isi jumlah diterima untuk minimal satu barang.',
            'jumlah.*.integer'     => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.*.min'         => 'Jumlah tidak boleh negatif.',
        ];
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM penerimaan WHERE idpenerimaan = ?', [$id])[0] ?? abort(404);
    }

    private function cariPengadaan($id)
    {
        return DB::select('SELECT idpengadaan, status FROM pengadaan WHERE idpengadaan = ?', [$id])[0] ?? abort(404);
    }
}
