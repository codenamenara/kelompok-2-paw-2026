<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{

// PAKE PLACEHOLDER DULU, NANTI KALO DATABASE SELESAI KITA CONNECT
    public function index()
    {
        $totalPenjualan = 2000000;

        $peringkatMenu = [
            ['nama' => 'pizza', 'terjual' => 70],
            ['nama' => 'es cendol', 'terjual' => 60],
            ['nama' => 'matcha labubu pizza', 'terjual' => 50]
        ];

        return view('dashboard', compact(
        'totalPenjualan',
        'peringkatMenu'
    ));
    }
}