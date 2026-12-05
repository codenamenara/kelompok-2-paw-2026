<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class DashboardController extends Controller
{

// PAKE PLACEHOLDER DULU, NANTI KALO DATABASE SELESAI KITA CONNECT
    public function index()
    {
       $menus = Menu::all();
       
       $totalPenjualan = 2000000;

       $peringkatMenu = Menu::orderBy('stok_menus', 'desc')
            ->take(3)
            ->get();

        return view('dashboard', compact(
        'totalPenjualan',
        'peringkatMenu'
    ));
    }
}