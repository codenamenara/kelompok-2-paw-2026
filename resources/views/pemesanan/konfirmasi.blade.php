<style>
    body { margin: 0; }
    .konfirmasi {
        --latar: #FFFEE4;
        --utama: #FFAE00;
        --aksen: #B20000;
        --teks: #29251F;
        min-height: 100vh;
        padding: 24px 16px;
        background: var(--latar);
        color: var(--teks);
        font-family: sans-serif;
    }
    .konfirmasi * { box-sizing: border-box; }
    .konfirmasi .kartu { max-width: 480px; margin: 0 auto; padding: 24px; border-radius: 12px; background: #fff; }
    .konfirmasi h1 { margin: 0 0 8px; font-size: 26px; }
    .konfirmasi .status { display: inline-block; padding: 4px 12px; border-radius: 999px; background: var(--utama); font-size: 13px; font-weight: 700; }
    .konfirmasi .info { margin: 16px 0; padding: 12px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; font-size: 14px; }
    .konfirmasi .info p { margin: 4px 0; }
    .konfirmasi .daftar { margin: 0 0 12px; padding: 0; list-style: none; }
    .konfirmasi .daftar li { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; font-size: 15px; }
    .konfirmasi .total { display: flex; justify-content: space-between; padding-top: 12px; border-top: 1px solid #ddd; font-size: 18px; font-weight: bold; }
    .konfirmasi .harga { color: var(--aksen); }
    .konfirmasi .petunjuk { margin: 16px 0; padding: 10px 12px; border-radius: 8px; background: #FFF1CC; font-size: 14px; }
    .konfirmasi .tombol { display: block; padding: 12px; border-radius: 8px; background: var(--utama); color: var(--teks); font-weight: 600; text-align: center; text-decoration: none; }
    .konfirmasi .tombol:hover { filter: brightness(0.92); }
</style>

<div class="konfirmasi">
    <div class="kartu">
        <h1>Pesanan #{{ $pesanan->id }}</h1>

        <span class="status">
            {{ match ($pesanan->status) {
                'pending'              => 'Menunggu Pembayaran',
                'lunas'                => 'Lunas',
                'diproses', 'processed' => 'Diproses',
                'selesai', 'done'      => 'Selesai',
                default                => ucfirst($pesanan->status),
            } }}
        </span>

        <div class="info">
            <p>Nomor Meja: <strong>{{ $pesanan->nomor_meja }}</strong></p>
            @if ($pesanan->catatan)
                <p>Catatan: {{ $pesanan->catatan }}</p>
            @endif
        </div>

        <ul class="daftar">
            @foreach ($detail as $item)
                <li>
                    <span>{{ $item->nama_menu }} x{{ $item->jumlah }}</span>
                    <span>Rp{{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>

        <div class="total">
            <span>Total</span>
            <span class="harga">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
        </div>

        <p class="petunjuk">Silakan lakukan pembayaran, lalu tunggu pesananmu diproses.</p>

        <a class="tombol" href="{{ route('pemesanan.index') }}">Pesan Lagi</a>
    </div>
</div>