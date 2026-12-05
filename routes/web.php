<?php
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\StokMenuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
Route::post('/pemesanan/keranjang/{id}', [PemesananController::class, 'tambah'])->name('pemesanan.tambah');
Route::post('/pemesanan/keranjang/{id}/kurang', [PemesananController::class, 'kurangi'])->name('pemesanan.kurangi');
Route::post('/pemesanan/keranjang/{id}/hapus', [PemesananController::class, 'hapus'])->name('pemesanan.hapus');
Route::post('/pemesanan/kosongkan', [PemesananController::class, 'kosongkan'])->name('pemesanan.kosongkan');
Route::post('/pemesanan', [PemesananController::class, 'simpan'])->name('pemesanan.simpan');
Route::get('/pemesanan/{pesanan}', [PemesananController::class, 'konfirmasi'])
    ->whereNumber('pesanan')
    ->name('pemesanan.konfirmasi');
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/stok', [StokMenuController::class, 'index'])->name('stok.index');
Route::post('/stok/{menu}/tambah', [StokMenuController::class, 'tambahStok'])->name('stok.tambah');
