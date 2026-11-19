<?php
use App\Http\Controllers\PemesananController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
Route::post('/pemesanan/keranjang/{id}', [PemesananController::class, 'tambah'])->name('pemesanan.tambah');
Route::post('/pemesanan/keranjang/{id}/kurang', [PemesananController::class, 'kurangi'])->name('pemesanan.kurangi');
Route::post('/pemesanan/keranjang/{id}/hapus', [PemesananController::class, 'hapus'])->name('pemesanan.hapus');
Route::post('/pemesanan/kosongkan', [PemesananController::class, 'kosongkan'])->name('pemesanan.kosongkan');