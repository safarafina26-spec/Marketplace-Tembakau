# TESTING REPORT — TEMBAKAU MADURA

**Metode Pengujian:** Automated Feature Testing (PHPUnit) & Black Box Verification  
**Database Pengujian:** `tembakau_madura_test` (MySQL/MariaDB 10.4.32)  
**Hasil Eksekusi Terakhir:** `11 passed (51 assertions)` — 0 failed, 0 skipped.

---

## Ringkasan Skenario Pengujian

| No | Modul / Skenario | File Pengujian | Hasil |
|---|---|---|---|
| 1 | Registrasi user valid (role petani & format nomor HP Indonesia) | `tests/Feature/AuthTest.php` | PASS |
| 2 | Penolakan registrasi role `admin` dari form publik | `tests/Feature/AuthTest.php` | PASS |
| 3 | Proteksi `RoleMiddleware` (petani diblokir 403 dari `/admin/dashboard`) | `tests/Feature/AuthTest.php` | PASS |
| 4 | Akses Admin ke `/admin/dashboard` | `tests/Feature/AuthTest.php` | PASS |
| 5 | Tampilan dashboard & pembaruan profil pengguna | `tests/Feature/ProfileTest.php` | PASS |
| 6 | CRUD produk, filter marketplace, & blokir 403 edit/hapus produk milik penjual lain | `tests/Feature/ProductMarketplaceTest.php` | PASS |
| 7 | Pengajuan penawaran, counter offer, penerimaan, chat, & isolasi percakapan/penawaran (403 untuk pihak ketiga) | `tests/Feature/OfferNegotiationTest.php` | PASS |
| 8 | Pembuatan pesanan dari offer accepted, pengurangan stok, penguncian snapshot harga, & pencegahan overselling | `tests/Feature/OrderTransactionTest.php` | PASS |
| 9 | Admin dashboard, verifikasi akun, kategori, ekspor CSV, & ulasan hanya untuk pesanan selesai | `tests/Feature/AdminReviewTest.php` | PASS |

## Perintah Menjalankan Pengujian
```bash
php artisan test
```
