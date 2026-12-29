# INSTALLATION GUIDE — TEMBAKAU MADURA

## Prasyarat Lingkungan
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`)
- MySQL / MariaDB (mis. XAMPP)
- Composer

## Langkah Instalasi Lokal

1. **Pastikan layanan MySQL aktif** melalui XAMPP Control Panel.
2. **Buat database MySQL**:
   ```sql
   CREATE DATABASE IF NOT EXISTS tembakau_madura CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE IF NOT EXISTS tembakau_madura_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. **Konfigurasi `.env`**:
   Pastikan pengaturan database pada `.env` mengarah ke MySQL:
   ```env
   APP_NAME="TEMBAKAU MADURA"
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tembakau_madura
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Instal dependensi & generate application key** (jika belum):
   ```bash
   composer install
   php artisan key:generate
   php artisan storage:link
   ```
5. **Jalankan migrasi dan seeder demo**:
   ```bash
   php artisan migrate --seed
   ```
6. **Jalankan server pengembangan lokal**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

## Akun Demo Lokal (Seeder)
Semua akun demo lokal menggunakan password default: `Madura#2026!`  
> **Penting:** Segera ubah password akun-akun ini sebelum digunakan di lingkungan produksi.

| Role | Email | Status Verifikasi |
|---|---|---|
| Admin | `admin@tembakaumadura.test` | Verified |
| Petani | `petani@tembakaumadura.test` | Verified |
| Pengepul | `pengepul@tembakaumadura.test` | Verified |
| Pedagang | `pedagang@tembakaumadura.test` | Verified |
| Gudang Tembakau | `gudang@tembakaumadura.test` | Verified |
