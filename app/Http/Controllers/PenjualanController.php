<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PenjualanController extends Controller
{
    public function index()
    {
        $data = DB::select(
            'SELECT v.*,
                    (SELECT COUNT(*) FROM detail_penjualan d
                    WHERE d.penjualan_idpenjualan = v.`NO`) AS jml_item
            FROM V_PENJUALAN v
            ORDER BY v.`NO` DESC'
        );

        return view('penjualan.index', compact('data'));
    }

    public function show($id)
    {
        $p = DB::select(
            'SELECT `NO` AS id, Tanggal AS tanggal, Kasir AS kasir, `Margin (%)` AS margin,
                    Subtotal AS subtotal, PPN AS ppn, Total AS total
             FROM V_PENJUALAN WHERE `NO` = ?',
            [$id]
        )[0] ?? abort(404);

        $item = DB::select(
            'SELECT `Nama Merchandise` AS nama, Jumlah AS jumlah,
                    `Harga Satuan` AS harga, Subtotal AS subtotal
             FROM V_DETAIL_PENJUALAN WHERE Penjualan = ? ORDER BY `NO`',
            [$id]
        );

        return view('penjualan.show', compact('p', 'item'));
    }

    public function create()
    {
        if ($this->marginAktif() === null) {
            return redirect()->route('penjualan.index')->with('error', $this->pesanMargin());
        }

        return view('penjualan.create', ['barang' => $this->dataBarang()]);
    }

    public function store(Request $request)
    {
        if ($this->marginAktif() === null) {
            return back()->withInput()->with('error', $this->pesanMargin());
        }

        $v = $request->validate($this->aturan(), $this->pesan());
        $items = $this->rapikan($v['items']);

        try {
            $id = DB::transaction(function () use ($items) {
                $this->pastikanStok($items);

                $pertama = array_shift($items);

                // prosedur ini mengembalikan satu baris: idpenjualan yang baru dibuat
                $id = (int) DB::select('CALL tambahPenjualan(?, ?, ?)', [
                    auth_user('iduser'), $pertama['jumlah'], $pertama['idbarang'],
                ])[0]->idpenjualan;

                foreach ($items as $i) {
                    DB::statement('CALL tambahDetailPenjualan(?, ?, ?)', [
                        $i['jumlah'], $i['idbarang'], $id,
                    ]);
                }

                return $id;
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penjualan.show', $id)
            ->with('success', "Penjualan #$id tersimpan. Stok sudah dikurangi.");
    }

    public function edit($id)
    {
        $p = $this->cari($id);

        if ($pesan = $this->tolakUbah($p)) {
            return redirect()->route('penjualan.show', $id)->with('error', $pesan);
        }

        // rincian tersimpan, untuk mengisi form (syarat 5)
        $items = DB::select(
            'SELECT idbarang, jumlah FROM detail_penjualan
             WHERE penjualan_idpenjualan = ? ORDER BY iddetail_penjualan',
            [$id]
        );

        return view('penjualan.edit', [
            'p' => $p, 'items' => $items, 'barang' => $this->dataBarang(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $p = $this->cari($id);

        if ($pesan = $this->tolakUbah($p)) {
            return redirect()->route('penjualan.show', $id)->with('error', $pesan);
        }

        $v = $request->validate($this->aturan(), $this->pesan());
        $items = $this->rapikan($v['items']);

        try {
            // Satu transaksi (syarat 5): kalau stok tidak cukup atau ada langkah gagal,
            // rincian lama kembali seperti semula.
            DB::transaction(function () use ($id, $items) {
                $barangLama = array_column(DB::select(
                    'SELECT DISTINCT idbarang FROM detail_penjualan WHERE penjualan_idpenjualan = ?',
                    [$id]
                ), 'idbarang');

                // 1) buang rincian lama beserta baris kartu stoknya, lalu hitung ulang saldo
                $this->buangRincian($id);
                hitung_ulang_stok($barangLama);

                // 2) stok cukup untuk rincian yang baru?
                $this->pastikanStok($items);

                // 3) isi ulang lewat prosedur (trigger menghitung harga, kartu stok, dan total header)
                foreach ($items as $i) {
                    DB::statement('CALL tambahDetailPenjualan(?, ?, ?)', [
                        $i['jumlah'], $i['idbarang'], $id,
                    ]);
                }

                hitung_ulang_stok(array_merge($barangLama, array_column($items, 'idbarang')));
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penjualan.show', $id)
            ->with('success', "Penjualan #$id berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $this->cari($id);

        // Penjualan tidak dipakai tabel lain. Yang ikut terhapus hanya miliknya sendiri:
        // rincian dan baris kartu stok. Itu yang disebut di dialog konfirmasi.
        DB::transaction(function () use ($id) {
            $barang = array_column(DB::select(
                'SELECT DISTINCT idbarang FROM detail_penjualan WHERE penjualan_idpenjualan = ?',
                [$id]
            ), 'idbarang');

            $this->buangRincian($id);
            DB::delete('DELETE FROM penjualan WHERE idpenjualan = ?', [$id]);

            hitung_ulang_stok($barang);
        });

        return redirect()->route('penjualan.index')
            ->with('success', "Penjualan #$id dihapus dan stok dikembalikan.");
    }

    // ---------- bantu ----------

    // id margin yang aktif, atau null kalau yang aktif bukan tepat satu
    private function marginAktif(): ?int
    {
        $m = DB::select('SELECT idmargin_penjualan AS id FROM margin_penjualan WHERE status = 1');

        return count($m) === 1 ? (int) $m[0]->id : null;
    }

    private function pesanMargin(): string
    {
        return 'Penjualan belum bisa diproses: harus ada tepat satu margin aktif. '
            . 'Minta Admin atau Manager mengaturnya di menu Margin.';
    }

    private function tolakUbah($p): ?string
    {
        $aktif = $this->marginAktif();

        if ($aktif === null) {
            return $this->pesanMargin();
        }
        if ($aktif !== (int) $p->idmargin_penjualan) {
            return "Penjualan #{$p->idpenjualan} dibuat dengan margin lain, dan harganya akan berubah kalau diubah sekarang, "
                . 'sehingga penjualan ini dikunci. Hapus lalu buat ulang kalau memang perlu.';
        }

        return null;
    }

    // Buang baris kartu stok jenis J milik rincian penjualan ini, lalu rinciannya.
    private function buangRincian($id): void
    {
        DB::delete(
            "DELETE FROM kartu_stok
             WHERE jenis_transaksi = 'J'
               AND idtransaksi IN (SELECT iddetail_penjualan
                                   FROM detail_penjualan WHERE penjualan_idpenjualan = ?)",
            [$id]
        );
        DB::delete('DELETE FROM detail_penjualan WHERE penjualan_idpenjualan = ?', [$id]);
    }

    // Stok cukup? Baris barang dikunci (FOR UPDATE) sampai transaksi selesai,
    // jadi kasir lain yang menjual barang yang sama menunggu giliran.
    private function pastikanStok(array $items): void
    {
        $ids = array_column($items, 'idbarang');
        $in  = implode(',', array_fill(0, count($ids), '?'));

        $stok = [];
        foreach (DB::select(
            "SELECT idbarang, nama, stokBarangSaatIni(idbarang) AS stok
             FROM barang WHERE idbarang IN ($in) FOR UPDATE",
            $ids
        ) as $s) {
            $stok[$s->idbarang] = $s;
        }

        foreach ($items as $i) {
            $s = $stok[$i['idbarang']];

            if ($i['jumlah'] > $s->stok) {
                throw new \DomainException(
                    "Stok {$s->nama} tidak cukup: tersedia {$s->stok}, diminta {$i['jumlah']}."
                );
            }
        }
    }

    private function dataBarang(): array
    {
        return DB::select(
            'SELECT idbarang AS id, nama, hargaJual(idbarang) AS harga,
                    stokBarangSaatIni(idbarang) AS stok
             FROM barang WHERE status = 1 ORDER BY nama'
        );
    }

    private function rapikan(array $items): array
    {
        return array_map(
            fn ($i) => ['idbarang' => (int) $i['idbarang'], 'jumlah' => (int) $i['jumlah']],
            array_values($items)
        );
    }

    private function aturan(): array
    {
        return [
            'items'            => 'required|array|min:1',
            'items.*.idbarang' => ['required', 'distinct', Rule::exists('barang', 'idbarang')->where('status', 1)],
            'items.*.jumlah'   => 'required|integer|min:1',
        ];
    }

    private function pesan(): array
    {
        return [
            'items.required'            => 'Tambahkan minimal satu barang.',
            'items.*.idbarang.required' => 'Pilih barang pada setiap baris.',
            'items.*.idbarang.distinct' => 'Barang yang sama tidak boleh dipilih dua kali.',
            'items.*.idbarang.exists'   => 'Barang tidak ditemukan atau sudah nonaktif.',
            'items.*.jumlah.required'   => 'Jumlah wajib diisi.',
            'items.*.jumlah.integer'    => 'Jumlah harus berupa bilangan bulat.',
            'items.*.jumlah.min'        => 'Jumlah minimal 1.',
        ];
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM penjualan WHERE idpenjualan = ?', [$id])[0] ?? abort(404);
    }
}
