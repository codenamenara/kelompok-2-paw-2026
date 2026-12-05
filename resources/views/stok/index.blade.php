<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stok Menu - Saraslice</title>
    <style>
        :root {
            --cream: #FFFEE4; --yellow: #FFAE00; --red: #B20000;
            --green: #66DC0B; --charcoal: #29251F;
        }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: var(--cream); color: var(--charcoal); font-family: sans-serif; }
        h1 { margin: 0 0 16px; }
        .ringkasan { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .kartu { background: #fff; border: 2px solid var(--charcoal); border-radius: 8px; padding: 10px 16px; }
        .kartu strong { display: block; font-size: 1.5rem; }
        .filter { margin-bottom: 16px; display: flex; gap: 8px; flex-wrap: wrap; }
        .filter a { padding: 6px 14px; border: 2px solid var(--charcoal); border-radius: 999px; color: var(--charcoal); text-decoration: none; }
        .filter a.aktif { background: var(--yellow); }
        .notif { padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .sukses { background: var(--green); }
        .error { background: var(--red); color: #fff; }
        .tabel-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: var(--charcoal); color: var(--cream); }
        .badge { padding: 3px 12px; border-radius: 999px; font-size: 0.85rem; font-weight: bold; white-space: nowrap; }
        .badge-habis { background: var(--red); color: #fff; }
        .badge-menipis { background: var(--yellow); color: var(--charcoal); }
        .badge-tersedia { background: var(--green); color: var(--charcoal); }
        form.beli { display: flex; gap: 6px; }
        form.beli input { width: 70px; padding: 6px; border: 2px solid var(--charcoal); border-radius: 6px; }
        form.beli button { padding: 6px 14px; background: var(--yellow); color: var(--charcoal); border: 2px solid var(--charcoal); border-radius: 6px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Stok Menu</h1>

    @if (session('success'))
        <div class="notif sukses">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="notif error">{{ $errors->first() }}</div>
    @endif

    <div class="ringkasan">
        <div class="kartu"><strong>{{ $total }}</strong> Total menu</div>
        <div class="kartu"><strong>{{ $menipis }}</strong> Menipis</div>
        <div class="kartu"><strong>{{ $habis }}</strong> Habis</div>
    </div>

    <div class="filter">
        <a href="{{ route('stok.index') }}" class="{{ !$kategori ? 'aktif' : '' }}">Semua</a>
        <a href="{{ route('stok.index', ['kategori' => 'food']) }}" class="{{ $kategori === 'food' ? 'aktif' : '' }}">Food</a>
        <a href="{{ route('stok.index', ['kategori' => 'beverage']) }}" class="{{ $kategori === 'beverage' ? 'aktif' : '' }}">Beverage</a>
        <a href="{{ route('stok.index', ['kategori' => 'dessert']) }}" class="{{ $kategori === 'dessert' ? 'aktif' : '' }}">Dessert</a>
    </div>

    <div class="tabel-wrap">
        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                    @php
                        $stok = $menu->stok_menus;
                        $kelas = $stok <= 0 ? 'habis' : ($stok <= 5 ? 'menipis' : 'tersedia');
                        $label = $stok <= 0 ? 'Habis' : ($stok <= 5 ? 'Menipis' : 'Tersedia');
                    @endphp
                    <tr>
                        <td>{{ $menu->nama_menus }}</td>
                        <td>{{ ucfirst($menu->kategori_menus) }}</td>
                        <td>{{ $stok }}</td>
                        <td><span class="badge badge-{{ $kelas }}">{{ $label }}</span></td>
                        <td>
                            <form class="beli" method="POST" action="{{ route('stok.tambah', $menu) }}">
                                @csrf
                                <input type="number" name="jumlah" value="10" min="1" max="500">
                                <button type="submit">Beli Lagi</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>