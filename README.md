# TEMBAKAU MADURA — Platform Digital Jual Beli Tembakau Madura

Aplikasi e-marketplace berbasis web untuk menghubungkan **Petani**, **Pengepul**, **Pedagang**, dan **Gudang Tembakau** di **Kabupaten Pamekasan, Jawa Timur**.

## Fitur Utama
- **Autentikasi & 5 Role RBAC**: Petani, Pengepul, Pedagang, Gudang Tembakau, dan Admin.
- **Profil Usaha**: Pengelolaan data usaha, nomor WhatsApp, alamat, kecamatan, dan foto profil.
- **Marketplace & Produk Tembakau**: CRUD produk, multi-foto, pencarian, filter (kategori, kualitas/grade, rentang harga, kecamatan, stok), serta produk terbaru dan populer.
- **Penawaran Harga (Offer)**: Pengajuan harga, terima, tolak, batal, dan harga balasan (*counter offer*) lengkap dengan riwayat.
- **Negosiasi Langsung**: Ruang percakapan terikat produk dan pihak terkait dengan pembaruan pesan otomatis (*polling*).
- **Pesanan & Transaksi**: Pembuatan pesanan dari penawaran yang disepakati menggunakan `DB::transaction` dan `lockForUpdate` untuk mencegah *overselling*, penguncian snapshot harga, serta pencatatan pembayaran kesepakatan langsung.
- **Notifikasi & Ulasan**: Notifikasi aktivitas di dashboard serta ulasan dua arah (1–5 bintang) setelah pesanan selesai.
- **Dashboard Admin**: Statistik pengguna/produk/transaksi, grafik interaktif (Chart.js), verifikasi akun, manajemen kategori, dan ekspor laporan CSV.

## Teknologi
- **Backend**: PHP 8.2, Laravel 11, Laravel Eloquent ORM
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, Blade Template, Chart.js
- **Database**: MySQL / MariaDB (`tembakau_madura`)

## Dokumentasi Terkait
- [INSTALLATION.md](INSTALLATION.md) — Panduan instalasi dan konfigurasi lokal
- [SYSTEM_ARCHITECTURE.md](SYSTEM_ARCHITECTURE.md) — Arsitektur sistem, Use Case, dan Activity Diagram
- [DATABASE.md](DATABASE.md) — ERD dan spesifikasi 13 tabel database
- [USER_GUIDE.md](USER_GUIDE.md) — Panduan penggunaan untuk setiap role
- [TESTING.md](TESTING.md) — Laporan hasil Black Box Testing & pengujian hak akses
