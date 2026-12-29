# USER GUIDE — TEMBAKAU MADURA

## 1. Registrasi & Login
- Klik **Daftar** pada navigasi atas, pilih jenis akun (**Petani**, **Pengepul**, **Pedagang**, atau **Gudang Tembakau**), isi nomor WhatsApp yang valid, kecamatan di Kabupaten Pamekasan, dan password minimal 8 karakter (kombinasi huruf dan angka).
- Masuk melalui halaman **Masuk** menggunakan email dan password.

## 2. Panduan Berdasarkan Role
- **Petani**: Buka **Dashboard** &rarr; **Unggah Produk Tembakau** untuk menambahkan jenis, varietas, grade, stok, harga awal, dan foto produk. Pantau **Penawaran** masuk untuk menerima, menolak, atau mengirim harga balasan (*counter offer*).
- **Pengepul & Pedagang**: Jelajahi **Marketplace**, gunakan filter (kategori, grade, kecamatan, rentang harga, stok), lalu ajukan penawaran pada halaman detail produk. Jika berstatus `can_sell` (diaktifkan Admin), dapat menjual kembali produk.
- **Gudang Tembakau**: Cari produk sesuai kualitas dan jumlah stok besar di **Marketplace**, ajukan penawaran, lakukan negosiasi melalui chat, dan buat pesanan setelah harga disepakati.
- **Admin**: Masuk ke **Dashboard Admin** untuk memantau statistik & grafik, memverifikasi akun pengguna (`/admin/users`), mengelola kategori produk (`/admin/categories`), dan mengekspor laporan transaksi CSV (`/admin/export/transactions`).

## 3. Alur Penawaran, Negosiasi, Pesanan & Ulasan
1. Pembeli mengirim penawaran dari halaman detail produk.
2. Penjual dan pembeli dapat berdiskusi di halaman **Negosiasi** serta saling mengirim *counter offer*.
3. Saat salah satu pihak menekan **Terima Penawaran**, muncul tombol **Buat Pesanan dari Kesepakatan Ini**.
4. Sistem mengunci harga yang disepakati, mengurangi stok produk secara aman, dan membuat catatan transaksi langsung (pembayaran dilakukan berdasarkan kesepakatan langsung penjual & pembeli).
5. Setelah status pesanan menjadi **Selesai**, kedua pihak dapat memberikan ulasan bintang 1–5.
