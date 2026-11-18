<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
{
    $menus = [
        ['id' => 1, 'nama' => 'Nasi Goreng',  'harga' => 25000, 'stok' => 10],
        ['id' => 2, 'nama' => 'Mie Ayam',     'harga' => 20000, 'stok' => 5],
        ['id' => 3, 'nama' => 'Es Jeruk',     'harga' => 8000,  'stok' => 0],
    ];

    return view('pemesanan.index', compact('menus'));
}
}
