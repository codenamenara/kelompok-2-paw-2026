<style>
    :root {
        --warna-latar: #FFFEE4;
        --warna-utama: #FFAE00;
        --warna-aksen: #B20000;
        --warna-teks: #29251F;
    }
    body { background: var(--warna-latar); color: var(--warna-teks); font-family: sans-serif; }
    .harga { color: var(--warna-aksen); font-weight: bold; }
    a.tombol { background: var(--warna-utama); color: var(--warna-teks); padding: 8px 12px; border-radius: 8px; text-decoration: none; }
</style>

<h1>Pesanan #{{ $pesanan->id }}</h1>

<p>Status:
    {{ match ($pesanan->status) {
        'pending'   => 'Sedang Menunggu Konfirmasi',
        'processed' => 'Sedang Diproses',
        'done'      => 'Pesanan Selesai',
        default     => $pesanan->status,
    } }}
</p>
<p>Nomor Meja: {{ $pesanan->nomor_meja }}</p>

@if ($pesanan->catatan)
    <p>Catatan: {{ $pesanan->catatan }}</p>
@endif

<ul>
    @foreach ($detail as $item)
        <li>
            {{ $item->nama_menu }} x{{ $item->jumlah }}
            — Rp{{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}
        </li>
    @endforeach
</ul>

<p class="harga">Total: Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>

<a class="tombol" href="{{ route('pemesanan.index') }}">Pesan Lagi</a>