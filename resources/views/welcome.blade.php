@php
    $apps = [
        [
            'file' => 'unduh/pasarlive-pembeli.apk',
            'name' => 'Pasar Live — app pembeli',
            'desc' => 'Jelajahi toko, masukkan ke keranjang, pilih ongkir kurir, bayar virtual account, lalu lacak paket.',
            'accounts' => ['andi@pasarlive.test', 'sinta@pasarlive.test', 'rizky@pasarlive.test', 'dewi@pasarlive.test'],
        ],
        [
            'file' => 'unduh/pasarlive-penjual.apk',
            'name' => 'Pasar Live Penjual — app toko',
            'desc' => 'Ringkasan penjualan, kelola produk dan kategori, proses pesanan masuk, dan isi nomor resi.',
            'accounts' => ['batiklestari@pasarlive.test', 'gadgetnusantara@pasarlive.test', 'dapurrumah@pasarlive.test', 'kopikintamani@pasarlive.test'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pasar Live — Demo Marketplace Multi-Toko</title>
    <meta name="description" content="Demo aplikasi marketplace multi-toko: app pembeli dan app penjual untuk Android.">
    <style>
        :root { --bg:#f6f7f9; --card:#fff; --ink:#16202c; --muted:#5b6675; --line:#e3e7ec; --brand:#e2552b; --brand-ink:#fff; --soft:#fff3ee; }
        @media (prefers-color-scheme: dark) { :root { --bg:#0f141a; --card:#171e27; --ink:#e8edf3; --muted:#9aa6b4; --line:#26303c; --brand:#ff7a4d; --brand-ink:#1a0f0a; --soft:#2a1b15; } }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--ink); font:16px/1.55 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; }
        .wrap { max-width:960px; margin:0 auto; padding:40px 16px 56px; }
        .badge { display:inline-block; background:var(--soft); color:var(--brand); font-weight:600; font-size:13px; padding:4px 10px; border-radius:999px; }
        h1 { font-size:clamp(28px,5vw,40px); line-height:1.15; margin:14px 0 10px; }
        .lead { color:var(--muted); max-width:640px; margin:0 0 28px; }
        .grid { display:grid; gap:16px; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); }
        .card { background:var(--card); border:1px solid var(--line); border-radius:14px; padding:22px; }
        .card h2 { font-size:19px; margin:0 0 6px; }
        .card p { color:var(--muted); margin:0 0 16px; font-size:15px; }
        .btn { display:inline-block; background:var(--brand); color:var(--brand-ink); text-decoration:none; font-weight:600; padding:11px 18px; border-radius:10px; }
        .btn[aria-disabled="true"] { opacity:.5; pointer-events:none; }
        .acc { margin:16px 0 0; padding:12px 14px; background:var(--bg); border-radius:10px; font-size:14px; }
        .acc b { display:block; margin-bottom:4px; }
        code { font-family:ui-monospace,Consolas,monospace; font-size:13.5px; word-break:break-all; }
        .steps { margin-top:24px; }
        .steps ol { margin:8px 0 0; padding-left:20px; color:var(--muted); }
        .steps li { margin-bottom:6px; }
        footer { margin-top:28px; color:var(--muted); font-size:13px; }
    </style>
</head>
<body>
<div class="wrap">
    <span class="badge">Demo Android</span>
    <h1>Pasar Live — Marketplace Multi-Toko</h1>
    <p class="lead">Dua aplikasi: pembeli belanja dari banyak toko dalam satu app, penjual mengelola produk dan pesanannya sendiri. Pasang keduanya untuk mencoba alur dari pesan sampai paket dikirim.</p>

    <div class="grid">
        @foreach ($apps as $app)
            @php $ready = file_exists(public_path($app['file'])); @endphp
            <div class="card">
                <h2>{{ $app['name'] }}</h2>
                <p>{{ $app['desc'] }}</p>
                <a class="btn" href="{{ $ready ? asset($app['file']) : '#' }}" @unless ($ready) aria-disabled="true" @endunless>
                    {{ $ready ? 'Unduh APK' : 'APK segera tersedia' }}
                </a>
                <div class="acc">
                    <b>Akun demo (sandi <code>password</code>)</b>
                    @foreach ($app['accounts'] as $email)
                        <code>{{ $email }}</code><br>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="card steps">
        <h2>Coba alur lengkap</h2>
        <ol>
            <li>Di app pembeli, masuk sebagai <code>andi@pasarlive.test</code>, pilih toko, tambah produk ke keranjang.</li>
            <li>Pilih layanan kurir (ongkir dihitung otomatis), lalu pilih bank virtual account.</li>
            <li>Di halaman menunggu pembayaran, tekan tombol bayar simulasi — pesanan berubah menjadi dibayar.</li>
            <li>Di app penjual, masuk ke toko yang sama, buka pesanan, lalu isi nomor resi.</li>
            <li>Kembali ke app pembeli untuk melacak paket.</li>
        </ol>
    </div>

    <footer>Server demo: pembayaran, ongkir, dan pelacakan resi memakai simulasi. Data bisa direset sewaktu-waktu. · JagoFlutter</footer>
</div>
</body>
</html>
