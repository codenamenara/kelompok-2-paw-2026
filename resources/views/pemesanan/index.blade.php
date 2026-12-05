<style>
    body { margin: 0; }

    .pemesanan {
    --latar: #FFFEE4;
    --utama: #FFAE00;
    --aksen: #B20000;
    --sukses: #66DC0B;
    --teks: #29251F;

    width: 100vw;
    min-height: 100vh;
    margin-left: calc(50% - 50vw);
    padding: 30px 40px;
    background: var(--latar);
    color: var(--teks);
    font-family: sans-serif;
}
    .pemesanan * { box-sizing: border-box; }
    .pemesanan h1, .pemesanan h2, .pemesanan h3, .pemesanan p { margin: 0; }
    .pemesanan [hidden] { display: none !important; }
    .pemesanan button {
        border: 0; border-radius: 8px; padding: 8px 12px;
        background: var(--utama); color: var(--teks);
        font: inherit; font-weight: 600; cursor: pointer;
    }
    .pemesanan button:hover { filter: brightness(0.92); }
    .pemesanan .inline { display: inline; }
    .pemesanan .harga { color: var(--aksen); font-weight: bold; }
    .pemesanan .pesan-error { color: var(--aksen); margin-bottom: 12px; }

    .pemesanan .halaman {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 380px;
    gap: 28px;
    align-items: start;

    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
}

    .pemesanan .banner { padding: 24px; margin-bottom: 20px; border-radius: 12px; background: linear-gradient(100deg, #FFC85A, var(--utama)); }
    .pemesanan .banner h2 { color: var(--aksen); font-size: 28px; font-style: italic; text-transform: uppercase; line-height: 1.1; }
    .pemesanan .banner p { display: inline-block; margin-top: 10px; padding: 3px 10px; border-radius: 6px; background: #fff; font-size: 13px; font-weight: 600; }

    .pemesanan .cari { width: 100%; padding: 10px 14px; margin-bottom: 14px; border: 0; border-radius: 12px; background: #fff; font: inherit; }
    .pemesanan .kategori { display: flex; gap: 10px; margin-bottom: 18px; }
    .pemesanan .chip { background: #fff; }
    .pemesanan .chip.aktif { box-shadow: inset 0 0 0 2px var(--utama); }

    .pemesanan .daftar-menu { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; }
    .pemesanan .kartu { display: flex; flex-direction: column; gap: 8px; padding: 14px; border-radius: 12px; background: #fff; }
    .pemesanan .foto { display: grid; place-items: center; height: 90px; border-radius: 10px; background: #FFF1CC; font-size: 40px; }
    .pemesanan .label { align-self: flex-start; padding: 2px 8px; border-radius: 8px; font-size: 12px; }
    .pemesanan .label.tersedia { background: var(--sukses); }
    .pemesanan .label.habis { background: #ddd; }
    .pemesanan .kartu-bawah { display: flex; align-items: center; justify-content: space-between; margin-top: auto; }
    .pemesanan .tombol-tambah { min-width: 32px; padding: 4px 10px; font-size: 18px; }

    .pemesanan .panel { position: sticky; top: 16px; padding: 16px; border-radius: 12px; background: #fff; }
    .pemesanan .panel h2 { margin-bottom: 12px; }
    .pemesanan .item { display: flex; justify-content: space-between; gap: 8px; margin: 12px 0; font-size: 14px; }
    .pemesanan .stepper { display: flex; align-items: center; gap: 6px; margin-top: 6px; }
    .pemesanan .mini { padding: 2px 8px; font-size: 13px; }
    .pemesanan .mini.hapus { background: var(--aksen); color: #fff; }
    .pemesanan .total { display: flex; justify-content: space-between; margin: 16px 0; padding-top: 12px; border-top: 1px solid #ddd; font-size: 17px; font-weight: bold; }
    .pemesanan .form-pesan label { display: block; margin-top: 8px; font-size: 14px; }
    .pemesanan .form-pesan input, .pemesanan .form-pesan textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 8px; font: inherit; }
    .pemesanan .tombol-pesan { width: 100%; margin-top: 12px; padding: 12px; }
    .pemesanan .tombol-kosongkan { margin-top: 8px; background: transparent; color: var(--aksen); text-decoration: underline; }
    .pemesanan .stepper { gap: 8px; }
    .pemesanan .stepper form { display: flex; margin: 0; }
    .pemesanan .stepper > span { min-width: 24px; text-align: center; font-weight: 600; }
    .pemesanan .mini { min-width: 30px; height: 30px; padding: 0 10px; font-size: 15px; line-height: 1; }
    .pemesanan .mini.hapus { padding: 0 12px; }

    /* Baris harga dan tombol + di kartu menu */
    .pemesanan .kartu-bawah { min-height: 36px; }
    .pemesanan .kartu-bawah form { display: flex; margin: 0; }
    .pemesanan .tombol-tambah { min-width: 36px; height: 36px; padding: 0; font-size: 20px; line-height: 1; }

    /* Form pesan */
    .pemesanan .form-pesan label { margin: 12px 0 4px; }
    .pemesanan .form-pesan textarea { resize: vertical; }

    /* Link Kosongkan keranjang */
    .pemesanan .panel > .inline { display: block; margin-top: 12px; text-align: center; }
    .pemesanan .tombol-kosongkan { margin: 0; padding: 4px; background: transparent; color: var(--aksen); font-size: 14px; font-weight: 400; text-decoration: underline; }

    /* SaraSlice Header */
.pemesanan .brand-header {
    max-width: 1400px;
    margin: 0 auto 30px auto;
    display: flex;
    align-items: center;
    gap: 20px;
}

.pemesanan .brand-logo {
    width: 89px;
    height: 89px;
    object-fit: contain;
}

.pemesanan .brand-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.pemesanan .brand-name {
    font-weight: 700;
    color: #463b2b;
    font-size: 43px;
    letter-spacing: -1.5px;
}

.pemesanan .brand-tagline {
    font-style: italic;
    color: #463b2b;
    font-size: 16px;
}

@media (max-width: 600px) {
    .pemesanan .brand-logo {
        width: 65px;
        height: 65px;
    }

    .pemesanan .brand-name {
        font-size: 30px;
    }

    .pemesanan .brand-tagline {
        font-size: 13px;
    }
}



</style>

<div class="pemesanan">
    <div class="pemesanan">

    <!-- SaraSlice Header -->
    <header class="brand-header">

        <img
            class="brand-logo"
            src="{{ asset('images/logo.png.png') }}"
            alt="SaraSlice Logo"
        >

        <div class="brand-info">
            <div class="brand-name">SaraSlice</div>

            <p class="brand-tagline">
                Every bite feels like the first one
            </p>
        </div>

    </header>

    <div class="halaman">
<div class="halaman">

    <div class="kolom-menu">
        <section class="banner">
            <h2>Pesan Sendiri,<br>Langsung dari meja, tanpa perlu ngantri</h2>
            <p>Pilih menu, isi nomor meja, lalu bayar. Simpel!</p>
        </section>

        @if (session('error'))
            <p class="pesan-error">{{ session('error') }}</p>
        @endif

        <input type="search" id="cari" class="cari" placeholder="Cari menu..." aria-label="Cari menu">

        <div class="kategori">
            <button type="button" class="chip aktif" data-kategori="semua">Semua</button>
            <button type="button" class="chip" data-kategori="food">Makanan</button>
            <button type="button" class="chip" data-kategori="beverage">Minuman</button>
        </div>

        <div class="daftar-menu">
            @foreach ($menus as $menu)
                @php $sisa = $menu['stok'] - ($keranjang[$menu['id']]['jumlah'] ?? 0); @endphp
                <article class="kartu" data-kategori="{{ $menu['kategori'] }}" data-nama="{{ mb_strtolower($menu['nama']) }}">
                    <div class="foto">{{ $menu['kategori'] === 'beverage' ? '🥤' : '🍛' }}</div>
                    <h3>{{ $menu['nama'] }}</h3>

                    @if ($sisa > 0)
                        <span class="label tersedia">Tersedia ({{ $sisa }})</span>
                    @else
                        <span class="label habis">Habis</span>
                    @endif

                    <div class="kartu-bawah">
                        <span class="harga">Rp{{ number_format($menu['harga'], 0, ',', '.') }}</span>
                        @if ($sisa > 0)
                            <form class="inline" action="{{ route('pemesanan.tambah', $menu['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="tombol-tambah" aria-label="Tambah {{ $menu['nama'] }}">+</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <p id="kosong" hidden>Menu tidak ditemukan.</p>
    </div>

    <aside class="panel">
        <h2>Pesanan Saya</h2>

        @forelse ($keranjang as $id => $item)
            <div class="item">
                <div>
                    <strong>{{ $item['nama'] }}</strong>
                    <div class="stepper">
                        <form class="inline" action="{{ route('pemesanan.kurangi', $id) }}" method="POST">
                            @csrf
                            <button type="submit" class="mini">−</button>
                        </form>
                        <span>{{ $item['jumlah'] }}</span>
                        <form class="inline" action="{{ route('pemesanan.tambah', $id) }}" method="POST">
                            @csrf
                            <button type="submit" class="mini">+</button>
                        </form>
                        <form class="inline" action="{{ route('pemesanan.hapus', $id) }}" method="POST">
                            @csrf
                            <button type="submit" class="mini hapus">Hapus</button>
                        </form>
                    </div>
                </div>
                <span class="harga">Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
            </div>
        @empty
            <p>Keranjang masih kosong.</p>
        @endforelse

        <div class="total">
            <span>Total</span>
            <span class="harga">Rp{{ number_format($total, 0, ',', '.') }}</span>
        </div>

        @if (count($keranjang) > 0)
            <form class="form-pesan" action="{{ route('pemesanan.simpan') }}" method="POST">
                @csrf
                <label for="nomor_meja">Nomor Meja</label>
                <input type="number" name="nomor_meja" id="nomor_meja" min="1" value="{{ old('nomor_meja') }}" required>

                <label for="catatan">Catatan</label>
                <textarea name="catatan" id="catatan" rows="3">{{ old('catatan') }}</textarea>

                @if ($errors->any())
                    <p class="pesan-error">{{ $errors->first() }}</p>
                @endif

                <button type="submit" class="tombol-pesan">Pesan Sekarang</button>
            </form>

            <form class="inline" action="{{ route('pemesanan.kosongkan') }}" method="POST"
                  onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                @csrf
                <button type="submit" class="tombol-kosongkan">Kosongkan keranjang</button>
            </form>
        @endif
    </aside>

</div>
</div>

<script>
    const kartu = document.querySelectorAll('.pemesanan .kartu');
    const cari = document.getElementById('cari');
    const chips = document.querySelectorAll('.pemesanan .chip');
    let kategoriAktif = 'semua';

    function filterMenu() {
        const kata = cari.value.trim().toLowerCase();
        let ada = 0;
        kartu.forEach(k => {
            const cocokKategori = kategoriAktif === 'semua' || k.dataset.kategori === kategoriAktif;
            const cocokNama = k.dataset.nama.includes(kata);
            const tampil = cocokKategori && cocokNama;
            k.hidden = !tampil;
            if (tampil) ada++;
        });
        document.getElementById('kosong').hidden = ada > 0;
    }

    cari.addEventListener('input', filterMenu);
    chips.forEach(c => c.addEventListener('click', () => {
        kategoriAktif = c.dataset.kategori;
        chips.forEach(x => x.classList.toggle('aktif', x === c));
        filterMenu();
    }));
</script>