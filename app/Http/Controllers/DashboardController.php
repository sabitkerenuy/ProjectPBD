<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // satu query berisi beberapa angka ringkasan; view menampilkan hanya yang boleh dilihat role ini
        $ringkas = DB::select(
            "SELECT
                (SELECT COUNT(*) FROM barang WHERE status = 1) AS barang_aktif,
                (SELECT COUNT(*) FROM vendor WHERE status = 'A') AS vendor_aktif,
                (SELECT COUNT(*) FROM pengadaan WHERE status IN ('P', 'S')) AS pengadaan_berjalan,
                (SELECT COUNT(*) FROM penjualan WHERE DATE(created_at) = CURDATE()) AS penjualan_hari_ini,
                (SELECT COALESCE(SUM(total_nilai), 0) FROM penjualan
                 WHERE DATE(created_at) = CURDATE()) AS omzet_hari_ini"
        )[0];

        // kartu stok bisa dilihat semua role, jadi daftar stok menipis tampil untuk semua
        $menipis = DB::select(
            'SELECT * FROM V_STOK_BARANG
            WHERE Status = 1 AND Stok <= ?
            ORDER BY Stok, `Nama Merchandise`',
            [config('toko.stok_menipis')]
        );

        return view('dashboard', compact('ringkas', 'menipis'));
    }
}
