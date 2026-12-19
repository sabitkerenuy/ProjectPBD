<?php

use Illuminate\Support\Facades\DB;

// ---------- Format angka (Modul 11) ----------
if (!function_exists('numberToRupiah')) {
    function numberToRupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('rupiahToNumber')) {
    function rupiahToNumber(string $rp): int
    {
        return (int) preg_replace('/\D/', '', $rp);
    }
}

// ---------- User yang sedang login ----------
// auth_user()           -> array [iduser, username, idrole, nama_role]
// auth_user('username') -> satu nilai saja
if (!function_exists('auth_user')) {
    function auth_user(?string $kunci = null)
    {
        $user = session('user');
        return $kunci ? ($user[$kunci] ?? null) : $user;
    }
}

// ---------- Hak akses ----------
// bisa('barang', 'tulis') -> true kalau role user ada di config/akses.php
if (!function_exists('bisa')) {
    function bisa(string $modul, string $aksi = 'lihat'): bool
    {
        $role = auth_user('idrole');
        return $role !== null
            && in_array($role, config("akses.$modul.$aksi", []), true);
    }
}

// Admin boleh mengelola semua akun.
// Manager hanya akun di bawahnya (role 3 ke atas).
if (!function_exists('bisa_kelola_user')) {
    function bisa_kelola_user(int $idroleTarget): bool
    {
        $role = auth_user('idrole');
        if ($role === 1) {
            return true;
        }
        if ($role === 2) {
            return $idroleTarget > 2;
        }
        return false;
    }
}

// ---------- Cek relasi sebelum hapus (syarat 7) ----------
// $daftar = ['Label yang tampil' => ['nama_tabel', 'kolom_fk']]
// Hasil: hanya relasi yang punya data, mis. ['Detail penjualan' => 3]
if (!function_exists('cek_relasi')) {
    function cek_relasi(array $daftar, $id): array
    {
        $hasil = [];
        foreach ($daftar as $label => [$tabel, $kolom]) {
            $jumlah = DB::select(
                "SELECT COUNT(*) AS jml FROM `$tabel` WHERE `$kolom` = ?",
                [$id]
            )[0]->jml;

            if ($jumlah > 0) {
                $hasil[$label] = $jumlah;
            }
        }
        return $hasil;
    }
}

if (!function_exists('pesan_relasi')) {
    function pesan_relasi(string $nama, array $relasi, string $saran = ''): string
    {
        $bagian = [];
        foreach ($relasi as $label => $jumlah) {
            $bagian[] = "$jumlah $label";
        }
        return "$nama tidak bisa dihapus karena masih dipakai oleh: "
            . implode(', ', $bagian) . '. ' . $saran;
    }
}


// ---------- Stok ----------
// Hitung ulang kolom `stock` di kartu_stok untuk barang-barang tertentu, lalu pastikan tidak ada saldo minus.
// Panggil DI DALAM DB::transaction(): kalau melempar DomainException, seluruh perubahan dibatalkan.
if (!function_exists('hitung_ulang_stok')) {
    function hitung_ulang_stok(array $daftarBarang): void
    {
        foreach (array_unique($daftarBarang) as $idbarang) {
            DB::statement('CALL hitungUlangStok(?)', [$idbarang]);

            $minus = DB::select(
                'SELECT b.nama
                 FROM kartu_stok k JOIN barang b ON b.idbarang = k.idbarang
                 WHERE k.idbarang = ? AND k.stock < 0
                 LIMIT 1',
                [$idbarang]
            );

            if ($minus) {
                throw new \DomainException(
                    "Perubahan ini membuat stok {$minus[0]->nama} menjadi minus, sehingga dibatalkan."
                );
            }
        }
    }
}
