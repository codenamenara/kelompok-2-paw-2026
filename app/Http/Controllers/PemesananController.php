<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    private function daftarMenu(): array
    {
        return [
    1 => ['id' => 1, 'nama' => 'Nasi Goreng', 'kategori' => 'food',     'harga' => 25000, 'stok' => 10],
    2 => ['id' => 2, 'nama' => 'Mie Ayam',    'kategori' => 'food',     'harga' => 20000, 'stok' => 5],
    3 => ['id' => 3, 'nama' => 'Es Jeruk',    'kategori' => 'beverage', 'harga' => 8000,  'stok' => 0],
    4 => ['id' => 4, 'nama' => 'Es Teh',      'kategori' => 'beverage', 'harga' => 5000,  'stok' => 8],
    5 => ['id' => 5, 'nama' => 'Es Krim Vanila', 'kategori' => 'dessert', 'harga' => 12000, 'stok' => 6],
    6 => ['id' => 6, 'nama' => 'Puding Coklat',  'kategori' => 'dessert', 'harga' => 10000, 'stok' => 0],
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
    public function simpan(Request $request)
{
    $request->validate([
        'nomor_meja' => 'required|integer|min:1',
        'catatan'    => 'nullable|string|max:255',
    ]);

    $keranjang = session('keranjang', []);

    if (empty($keranjang)) {
        return back()->with('error', 'Keranjang masih kosong.');
    }

    $menus = $this->daftarMenu();
    foreach ($keranjang as $id => $item) {
        if (!isset($menus[$id]) || $item['jumlah'] > $menus[$id]['stok']) {
            return back()->with('error', 'Stok ' . $item['nama'] . ' tidak cukup, cek keranjang lagi.');
        }
    }

    $total = 0;
foreach ($keranjang as $item) {
    $total += $item['harga'] * $item['jumlah'];
}

$pesanan = DB::transaction(function () use ($request, $keranjang, $total) {
    $pesanan = Pesanan::create([
        'user_id'     => 1, // sementara, nanti diganti auth()->id() dari login Nabila
        'nomor_meja'  => $request->nomor_meja,
        'catatan'     => $request->catatan,
        'total_harga' => $total,
    ]);

    foreach ($keranjang as $menuId => $item) {
        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'menu_id'    => $menuId,
            'nama_menu'  => $item['nama'],
            'harga'      => $item['harga'],
            'jumlah'     => $item['jumlah'],
        ]);
    }

    return $pesanan;
});

session()->forget('keranjang');

return redirect()->route('pemesanan.konfirmasi', $pesanan);
}
public function konfirmasi(Pesanan $pesanan)
{
    $detail = DetailPesanan::where('pesanan_id', $pesanan->id)->get();

    return view('pemesanan.konfirmasi', compact('pesanan', 'detail'));
}
}

