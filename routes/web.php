<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

// ---------- Hanya untuk yang BELUM login ----------
Route::middleware('cekTamu')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ---------- Hanya untuk yang SUDAH login ----------
Route::middleware('cekLogin')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (semua role boleh)
    Route::get('/profil', [ProfilController::class, 'index']);
    Route::put('/profil', [ProfilController::class, 'update']);

    // Tombol Aktifkan di menu Margin
    Route::patch('/margin/{id}/aktif', [MarginPenjualanController::class, 'aktifkan'])
        ->name('margin.aktif')
        ->middleware('akses:margin,tulis');

    // Modul CRUD: nama URL => controller. Nama ini juga kunci di config/akses.php.
    $modul = [
        'satuan'     => SatuanController::class,
        'barang'     => BarangController::class,
        'vendor'     => VendorController::class,
        'margin'     => MarginPenjualanController::class,
        'role'       => RoleController::class,
        'user'       => UserController::class,
        'pengadaan'  => PengadaanController::class,
        'penerimaan' => PenerimaanController::class,
        'penjualan'  => PenjualanController::class,
        'kartu-stok' => KartuStokController::class,
    ];

    // modul yang punya halaman detail (show)
    $punyaDetail = ['pengadaan', 'penerimaan', 'penjualan'];

    foreach ($modul as $nama => $controller) {
        // 1) tulis: create, store, edit, update, destroy
        Route::resource($nama, $controller)
            ->except(['index', 'show'])
            ->parameters([$nama => 'id'])
            ->middleware("akses:$nama,tulis");

        // 2) lihat: index (dan show untuk modul transaksi)
        Route::resource($nama, $controller)
            ->only(in_array($nama, $punyaDetail) ? ['index', 'show'] : ['index'])
            ->parameters([$nama => 'id'])
            ->middleware("akses:$nama,lihat");
    }
});
