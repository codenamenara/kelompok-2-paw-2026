<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemesananController extends Controller
{
    private function daftarMenu(): array
    {
        return [
            1 => ['id' => 1, 'nama' => 'Nasi Goreng', 'harga' => 25000, 'stok' => 10],
            2 => ['id' => 2, 'nama' => 'Mie Ayam',    'harga' => 20000, 'stok' => 5],
            3 => ['id' => 3, 'nama' => 'Es Jeruk',    'harga' => 8000,  'stok' => 0],
        ];
    }

    public function index()
    {
        $menus = $this->daftarMenu();
        $keranjang = session('keranjang', []);

        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('pemesanan.index', compact('menus', 'keranjang', 'total'));
    }

    public function tambah($id)
    {
        $menus = $this->daftarMenu();
        abort_unless(isset($menus[$id]), 404);
        $menu = $menus[$id];

        $keranjang = session('keranjang', []);
        $jumlahSekarang = $keranjang[$id]['jumlah'] ?? 0;

        if ($jumlahSekarang + 1 > $menu['stok']) {
            return back()->with('error', 'Stok ' . $menu['nama'] . ' tidak cukup.');
        }

        $keranjang[$id] = [
            'nama'   => $menu['nama'],
            'harga'  => $menu['harga'],
            'jumlah' => $jumlahSekarang + 1,
        ];
        session(['keranjang' => $keranjang]);

        return back();
    }

        public function kurangi($id)
    {
        $keranjang = session('keranjang', []);

        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah']--;

            if ($keranjang[$id]['jumlah'] <= 0) {
                unset($keranjang[$id]);
            }
        }

        session(['keranjang' => $keranjang]);

        return back();
    }

    public function hapus($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);

        return back();
    }

    public function kosongkan()
    {
        session()->forget('keranjang');

        return back();
    }
}