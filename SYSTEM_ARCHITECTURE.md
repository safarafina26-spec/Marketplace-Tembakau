# SYSTEM ARCHITECTURE — TEMBAKAU MADURA

**Nama Aplikasi:** TEMBAKAU MADURA  
**Tagline:** Platform Digital Jual Beli Tembakau Madura  
**Lokasi Penerapan:** Kabupaten Pamekasan, Jawa Timur  
**Metode Pengembangan:** Prototype Model (8 Tahap)  
**Arsitektur:** Laravel MVC + Service Layer + Form Request Validation + Policy/Middleware RBAC

---

## 1. Analisis Kebutuhan & Identitas Sistem

Aplikasi **TEMBAKAU MADURA** adalah e-marketplace berbasis web yang menghubungkan petani tembakau dengan pengepul, pedagang, dan gudang tembakau di Kabupaten Pamekasan, Jawa Timur. Sistem mendukung pemasaran hasil panen, penawaran harga (offer), negosiasi langsung berbasis percakapan, pemesanan dengan reservasi stok aman, pencatatan transaksi langsung, ulasan dua arah, notifikasi, serta moderasi dan pelaporan oleh Admin.

### Hasil Pemeriksaan Lingkungan Pengembangan
- **Workspace:** `c:\Users\LENOVO\Documents\Project TEMBAKAU` (kosong, siap inisialisasi).
- **PHP:** `8.2.12` (CLI, `C:\xampp\php\php.exe`) — memenuhi syarat Laravel 11.x (`>= 8.2`).
- **Database:** MariaDB `10.4.32` (`C:\xampp\mysql\bin\mysql.exe`) — kompatibel dengan MySQL driver Laravel.
- **Git:** `2.56.0` (`C:\Program Files\Git\cmd\git.exe`).
- **Composer & Layanan MySQL:** Composer belum terpasang secara global (akan diunduh `composer.phar` lokal pada Phase 2) dan service `mysqld` belum berjalan (akan dijalankan/dikonfigurasi pada Phase 2).

---

## 2. Matriks Role dan Hak Akses (RBAC)

| Fitur / Modul | Petani | Pengepul | Pedagang | Gudang | Admin |
|---|:---:|:---:|:---:|:---:|:---:|
| Registrasi & Login | Ya | Ya | Ya | Ya | Seed/CLI |
| Kelola Profil & Foto | Ya | Ya | Ya | Ya | Ya |
| Verifikasi Akun Pengguna | - | - | - | - | Ya |
| Lihat Katalog & Marketplace | Ya | Ya | Ya | Ya | Ya |
| CRUD Produk Sendiri | Ya | Opsional* | Opsional* | - | Semua |
| Ajukan Penawaran Harga | - | Ya | Ya | Ya | - |
| Terima / Tolak / Counter Offer | Ya | Ya | Ya | Ya | - |
| Negosiasi (Chat Terikat Produk) | Ya | Ya | Ya | Ya | Moderasi |
| Buat & Konfirmasi Pesanan | Ya (Penjual) | Ya | Ya | Ya | Pantau |
| Catat Pembayaran & Selesai | Ya | Ya | Ya | Ya | Pantau |
| Beri Ulasan (Transaksi Selesai) | Ya | Ya | Ya | Ya | - |
| Kelola Kategori, Laporan, Pengaduan | - | - | - | - | Ya |

> \* **Catatan:** Pengepul dan Pedagang dapat menjual kembali produk apabila mengaktifkan/memiliki status sebagai penjual terverifikasi atau mengelola produk miliknya sendiri.

---

## 3. Use Case Diagram

```mermaid
flowchart LR
    Petani((Petani))
    Pengepul((Pengepul))
    Pedagang((Pedagang))
    Gudang((Gudang Tembakau))
    Admin((Admin))

    subgraph "TEMBAKAU MADURA Marketplace"
        UC1["Registrasi & Login"]
        UC2["Kelola Profil Usaha"]
        UC3["Kelola Produk Tembakau (CRUD)"]
        UC4["Cari & Filter Marketplace"]
        UC5["Ajukan Penawaran Harga"]
        UC6["Balas / Terima / Tolak Penawaran"]
        UC7["Negosiasi via Chat"]
        UC8["Buat & Konfirmasi Pesanan"]
        UC9["Catat Pembayaran & Selesaikan Transaksi"]
        UC10["Beri Ulasan & Rating"]
        UC11["Verifikasi Akun & Kelola Kategori"]
        UC12["Moderasi, Laporan & Ekspor"]
    end

    Petani --- UC1
    Petani --- UC2
    Petani --- UC3
    Petani --- UC4
    Petani --- UC6
    Petani --- UC7
    Petani --- UC8
    Petani --- UC9
    Petani --- UC10

    Pengepul --- UC1
    Pengepul --- UC2
    Pengepul --- UC3
    Pengepul --- UC4
    Pengepul --- UC5
    Pengepul --- UC6
    Pengepul --- UC7
    Pengepul --- UC8
    Pengepul --- UC9
    Pengepul --- UC10

    Pedagang --- UC1
    Pedagang --- UC2
    Pedagang --- UC3
    Pedagang --- UC4
    Pedagang --- UC5
    Pedagang --- UC6
    Pedagang --- UC7
    Pedagang --- UC8
    Pedagang --- UC9
    Pedagang --- UC10

    Gudang --- UC1
    Gudang --- UC2
    Gudang --- UC4
    Gudang --- UC5
    Gudang --- UC7
    Gudang --- UC8
    Gudang --- UC9
    Gudang --- UC10

    Admin --- UC1
    Admin --- UC11
    Admin --- UC12
```

---

## 4. Activity Diagram Alur Utama

### 4.1 Alur Penawaran Harga hingga Negosiasi

```mermaid
flowchart TD
    A([Mulai]) --> B["Pembeli membuka detail produk"]
    B --> C["Input jumlah (kg), harga tawar, catatan"]
    C --> D{"Stok mencukupi & input valid?"}
    D -- Tidak --> C
    D -- Ya --> E["Simpan Offer (status: pending) & OfferHistory"]
    E --> F["Buat/Buka Conversation & kirim Notifikasi ke Penjual"]
    F --> G{"Keputusan Penjual"}
    G -- Terima --> H["Status Offer -> accepted"]
    G -- Tolak --> I["Status Offer -> rejected"]
    G -- Counter Offer --> J["Status Offer -> counter_offer & simpan harga balasan"]
    J --> K["Negosiasi via Chat (polling)"]
    K --> G
    H --> L["Lanjut ke Pembuatan Pesanan (Order)"]
    I --> M([Selesai])
    L --> M
```

### 4.2 Alur Pesanan & Transaksi (Database Transaction)

```mermaid
flowchart TD
    A([Offer Accepted]) --> B["DB::transaction mulai"]
    B --> C["Lock baris Product (lockForUpdate)"]
    C --> D{"Stok >= Jumlah Pesanan?"}
    D -- Tidak --> E["Rollback & tampilkan error stok tidak cukup"]
    D -- Ya --> F["Kurangi/Reservasi stok produk"]
    F --> G["Buat Order dengan snapshot harga & jumlah"]
    G --> H["Buat Transaction (status: pending)"]
    H --> I["Commit & kirim Notifikasi"]
    I --> J["Penjual & Pembeli konfirmasi proses/pengiriman"]
    J --> K["Unggah bukti pembayaran/penyelesaian (kesepakatan langsung)"]
    K --> L["Status Order -> selesai & Transaction -> completed"]
    L --> M["Buka akses Ulasan (1-5 bintang)"]
    M --> N([Selesai])
```

---

## 5. Arsitektur Teknis Laravel MVC + Service Layer

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/ (Register, Login, PasswordReset, Verification)
│   │   ├── DashboardController.php
│   │   ├── MarketplaceController.php
│   │   ├── ProductController.php
│   │   ├── OfferController.php
│   │   ├── NegotiationController.php
│   │   ├── OrderController.php
│   │   ├── TransactionController.php
│   │   ├── ReviewController.php
│   │   ├── NotificationController.php
│   │   ├── ProfileController.php
│   │   └── Admin/ (Dashboard, User, Category, Moderation, Report)
│   ├── Middleware/
│   │   ├── RoleMiddleware.php
│   │   └── EnsureAccountVerified.php
│   └── Requests/ (FormRequest per modul untuk validasi & sanitasi)
├── Models/ (13 Eloquent Models + SoftDeletes)
├── Policies/ (ProductPolicy, OfferPolicy, ConversationPolicy, OrderPolicy)
└── Services/
    ├── OfferService.php
    ├── NegotiationService.php
    ├── OrderTransactionService.php
    └── NotificationService.php
```

### Prinsip Keamanan Sistem
1. **Password Hashing:** `Hash::make()` (bcrypt/argon2id), tidak pernah plaintext.
2. **CSRF & XSS:** `@csrf` di seluruh form, Blade escaping `{{ }}` secara default, sanitasi input.
3. **SQL Injection:** Eloquent ORM & parameterized query builder.
4. **Otorisasi Ketat:** Middleware `role:...` + Policy untuk memastikan pemilik produk, pengirim/penerima penawaran, dan peserta percakapan tidak dapat diakses pihak lain.
5. **Integritas Stok & Harga:** `DB::transaction()` + `lockForUpdate()` saat konfirmasi pesanan; harga transaksi diambil dari snapshot penawaran yang disepakati, bukan dari input form client.
6. **Upload File Aman:** Validasi MIME type (`jpg, jpeg, png, webp`), batas ukuran maks 2MB, nama file acak (`Str::uuid()`), disimpan di `storage/app/public`.

---

## 6. Rencana Pengembangan 8 Phase & Daftar File Target

- **Phase 1:** Analisis, arsitektur, ERD, Use Case, Activity Diagram (`SYSTEM_ARCHITECTURE.md`, `DATABASE.md`).
- **Phase 2:** Setup Laravel, `.env` MySQL (`tembakau_madura`), `composer.phar`, `users` & `user_profiles` migrations, Auth (Register, Login, Logout, Reset Password), `RoleMiddleware`, `DatabaseSeeder` demo.
- **Phase 3:** Layout utama (Bootstrap 5, tema Hijau Tua `#1B4332`, Krem `#F8F5EE`, Putih `#FFFFFF`, Emas `#D4AF37`), Landing Page, Dashboard per role, Profil Pengguna.
- **Phase 4:** `categories`, `products`, `product_images`, CRUD Produk, Pencarian & Filter Marketplace, Halaman Detail Produk.
- **Phase 5:** `offers`, `offer_histories`, `conversations`, `messages`, `OfferService`, `NegotiationService`, Halaman Penawaran & Chat Negosiasi (polling AJAX).
- **Phase 6:** `orders`, `transactions`, `notifications`, `OrderTransactionService`, konfirmasi pesanan, pencatatan pembayaran langsung, notifikasi dashboard.
- **Phase 7:** `reviews`, Admin Dashboard (statistik, Chart.js, tabel terbaru, moderasi, verifikasi akun, kategori, ekspor CSV/laporan).
- **Phase 8:** Feature & Black Box Testing (PHPUnit), audit keamanan, serta kelengkapan dokumentasi (`README.md`, `INSTALLATION.md`, `USER_GUIDE.md`, `TESTING.md`).
