<?php

/*
| Halaman demo (/, /login, /masuk) dan "coba di browser" (/coba/{app}). APK di public/unduh dan build web Flutter
| di public/{path} diunggah manual (tidak di git); tombol tampil hanya bila filenya ada.
*/
return [
    'apps' => [
        'pembeli' => [
            'name' => 'Pasar Live — app pembeli',
            'desc' => 'Jelajahi toko, masukkan ke keranjang, pilih ongkir kurir, bayar virtual account, lalu lacak paket.',
            'apk' => 'unduh/pasarlive-pembeli.apk',
            'path' => 'toko',
            'accounts' => ['andi@pasarlive.test', 'sinta@pasarlive.test', 'rizky@pasarlive.test', 'dewi@pasarlive.test'],
        ],
        'penjual' => [
            'name' => 'Pasar Live Penjual — app toko',
            'desc' => 'Ringkasan penjualan, kelola produk dan kategori, proses pesanan masuk, dan isi nomor resi.',
            'apk' => 'unduh/pasarlive-penjual.apk',
            'path' => 'penjual',
            'accounts' => ['batiklestari@pasarlive.test', 'gadgetnusantara@pasarlive.test', 'dapurrumah@pasarlive.test', 'kopikintamani@pasarlive.test'],
        ],
    ],
];
