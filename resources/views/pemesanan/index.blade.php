<style>
    form { display: inline; }
    .baris-keranjang { margin: 8px 0; }
    .tombol-hapus { background: var(--warna-aksen); color: #fff; }
    :root {
        --warna-latar: #FFFEE4;
        --warna-utama: #FFAE00;
        --warna-aksen: #B20000;
        --warna-sukses: #66DC0B;
        --warna-teks: #29251F;
    }
    body { background: var(--warna-latar); color: var(--warna-teks); font-family: sans-serif; }
    .daftar-menu { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; }
    .kartu-menu { background: #fff; padding: 16px; border-radius: 12px; }
    .harga { color: var(--warna-aksen); font-weight: bold; }
    .label-tersedia { background: var(--warna-sukses); padding: 2px 8px; border-radius: 8px; }
    .label-habis { background: #ddd; padding: 2px 8px; border-radius: 8px; }
    button { background: var(--warna-utama); color: var(--warna-teks); border: 0; padding: 8px 12px; border-radius: 8px; cursor: pointer; }
    button:hover { filter: brightness(0.92); }
    .form-pesan form { display: block; }
    .form-pesan label { display: block; margin-top: 8px; }
    .halaman { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
    .kolom-keranjang { background: #fff; padding: 16px; border-radius: 12px; position: sticky; top: 16px; }
    @media (max-width: 800px) { .halaman { grid-template-columns: 1fr; } }
    .form-pesan input, .form-pesan textarea { width: 100%; box-sizing: border-box; }
    .form-pesan button { margin-top: 8px; }
</style>

<div class="halaman">
<div class="kolom-menu">

<h1>Pilih Menu</h1>

@if (session('error'))
    <p style="color: var(--warna-aksen);">{{ session('error') }}</p>
@endif

<div class="daftar-menu">
    @foreach ($menus as $menu)
        <div class="kartu-menu">
            <h3>{{ $menu['nama'] }}</h3>
            <p class="harga">Rp{{ number_format($menu['harga'], 0, ',', '.') }}</p>

            @php $sisa = $menu['stok'] - ($keranjang[$menu['id']]['jumlah'] ?? 0); @endphp

            @if ($sisa > 0)
                <span class="label-tersedia">Tersedia ({{ $sisa }})</span>
                <form action="{{ route('pemesanan.tambah', $menu['id']) }}" method="POST">
                    @csrf
                    <button type="submit">Tambah</button>
                </form>
            @else
                <span class="label-habis">Habis</span>
            @endif
        </div>
    @endforeach
</div>

</div>
<aside class="kolom-keranjang">

<h2>Keranjang</h2>

@forelse ($keranjang as $id => $item)
    <div class="baris-keranjang">
        {{ $item['nama'] }} x{{ $item['jumlah'] }}
        — Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}

        <form action="{{ route('pemesanan.kurangi', $id) }}" method="POST">
            @csrf
            <button type="submit">−</button>
        </form>

        <form action="{{ route('pemesanan.hapus', $id) }}" method="POST">
            @csrf
            <button type="submit" class="tombol-hapus">Hapus</button>
        </form>
    </div>
@empty
    <p>Keranjang masih kosong.</p>
@endforelse

<p><strong>Total: Rp{{ number_format($total, 0, ',', '.') }}</strong></p>
@if (count($keranjang) > 0)
    <form action="{{ route('pemesanan.kosongkan') }}" method="POST"
          onsubmit="return confirm('Serius gasi mau kau kosongkan seluruh keranjang?')">
        @csrf
        <button type="submit" class="tombol-hapus">Kosongkan Keranjang</button>
    </form>
@endif

@if (count($keranjang) > 0)
    <div class="form-pesan">
        <h2>Data Pesanan</h2>

        <form action="{{ route('pemesanan.simpan') }}" method="POST">
            @csrf

            <label for="nomor_meja">Nomor Meja</label>
            <input type="number" name="nomor_meja" id="nomor_meja" min="1" value="{{ old('nomor_meja') }}" required>

            <label for="catatan">Catatan</label>
            <textarea name="catatan" id="catatan" rows="3">{{ old('catatan') }}</textarea>

            @if ($errors->any())
                <p style="color: var(--warna-aksen);">{{ $errors->first() }}</p>
            @endif

            <button type="submit">Pesan Sekarang</button>
        </form>
    </div>
@endif

</aside>
</div>