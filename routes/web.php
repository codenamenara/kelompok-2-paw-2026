<?php
use App\Http\Controllers\PemesananController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');