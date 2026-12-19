<?php

return [
    'nama' => env('APP_NAME', 'PBD Merch'),

    // kode di kolom barang.jenis => nama yang ditampilkan
    'kategori' => [
        'N' => 'Nuigurumi',
        'S' => 'Acrylic Stand',
        'K' => 'Acrylic Keychain',
        'B' => 'Can Badge',
        'C' => 'Cheki',
    ],

    // stok sama atau di bawah angka ini dianggap menipis (Dashboard)
    'stok_menipis' => 5,
];
