<style>
    :root {
        --warna-latar: #FFFEE4;
        --warna-utama: #FFAE00;
        --warna-aksen: #B20000;
        --warna-sukses: #66DC0B;
        --warna-teks: #29251F;
    }
    body { background: var(--warna-latar); color: var(--warna-teks); font-family: sans-serif; }
    .daftar-menu { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .kartu-menu { background: #fff; padding: 16px; border-radius: 12px; }
    .harga { color: var(--warna-aksen); font-weight: bold; }
    .label-tersedia { background: var(--warna-sukses); padding: 2px 8px; border-radius: 8px; }
    .label-habis { background: #ddd; padding: 2px 8px; border-radius: 8px; }
    button { background: var(--warna-utama); color: var(--warna-teks); border: 0; padding: 8px 12px; border-radius: 8px; }
</style>

<h1>Pilih Menu</h1>

<div class="daftar-menu">
    @foreach ($menus as $menu)
        <div class="kartu-menu">
            <h3>{{ $menu['nama'] }}</h3>
            <p class="harga">Rp{{ number_format($menu['harga'], 0, ',', '.') }}</p>

            @if ($menu['stok'] > 0)
                <span class="label-tersedia">Tersedia ({{ $menu['stok'] }})</span>
                <button>Tambah</button>
            @else
                <span class="label-habis">Habis</span>
            @endif
        </div>
    @endforeach
</div>