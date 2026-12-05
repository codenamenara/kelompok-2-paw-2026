<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class StokMenuController extends Controller
{
    public function index (Request $request) {
        $query = Menu:: orderBy('stok_menus') -> orderBy('nama_menus');

        if ($request -> filled('kategori')) {
            $query -> where('kategori_menus', $request -> kategori);
        }

        return view('stok.index', [
            'menus' => $query -> get(),
            'total' => Menu::count(),
            'habis' => Menu::where('stok_menus', '<=', 0) -> count(),
            'menipis' => Menu::whereBetween('stok_menus', [1, 5]) -> count(),
            'kategori' => $request -> kategori,
        ]);
    }

    public function tambahStok (Request $request, Menu $menu) {
        $data = $request -> validate ([
            'jumlah' => 'required|integer|min:1|max:500',
        ]);

        $menu -> increment('stok_menus', $data['jumlah']);
        return back() -> with ('success', "Stok menu {$menu -> nama_menus} berhasil ditambah sebanyak {$data['jumlah']}");
    }
}
