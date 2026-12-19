<?php

// Matriks hak akses. Angka = idrole:
// 1 Admin, 2 Manager, 3 Kasir, 4 Staf Pengadaan, 5 Staf Gudang.
// 'lihat' = boleh membuka daftar dan detail.
// 'tulis' = boleh tambah, ubah, hapus.
return [
    'satuan'     => ['lihat' => [1, 2],          'tulis' => [1, 2]],
    'barang'     => ['lihat' => [1, 2],          'tulis' => [1, 2]],
    'vendor'     => ['lihat' => [1, 2, 4],       'tulis' => [1, 2]],
    'margin'     => ['lihat' => [1, 2],          'tulis' => [1, 2]],
    'role'       => ['lihat' => [1, 2],          'tulis' => [1]],
    'user'       => ['lihat' => [1, 2],          'tulis' => [1, 2]], // Manager dibatasi lagi oleh bisa_kelola_user()
    'pengadaan'  => ['lihat' => [1, 2, 4],       'tulis' => [1, 2, 4]],
    'penerimaan' => ['lihat' => [1, 2, 5],       'tulis' => [1, 2, 5]],
    'penjualan'  => ['lihat' => [1, 2, 3],       'tulis' => [1, 2, 3]],
    'kartu-stok' => ['lihat' => [1, 2, 3, 4, 5], 'tulis' => [1, 2]],
];
