# DATABASE DESIGN — TEMBAKAU MADURA

**Database Engine:** MySQL / MariaDB (`10.4.32-MariaDB`)  
**Nama Database:** `tembakau_madura`  
**Charset / Collation:** `utf8mb4` / `utf8mb4_unicode_ci`

---

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--|| user_profiles : "has one"
    users ||--o{ products : "sells"
    categories ||--o{ products : "categorizes"
    products ||--o{ product_images : "has many"
    products ||--o{ offers : "receives"
    users ||--o{ offers : "buys/sells"
    offers ||--o{ offer_histories : "tracks"
    products ||--o{ conversations : "discusses"
    offers ||--o| conversations : "links"
    conversations ||--o{ messages : "contains"
    offers ||--o| orders : "converts to"
    orders ||--|| transactions : "records"
    orders ||--o{ reviews : "receives"
    users ||--o{ notifications : "receives"
```

---

## 2. Spesifikasi 13 Tabel Database

### 1. `users`
Menyimpan kredensial dan role utama pengguna (SoftDeletes).
- `id` (BIGINT UNSIGNED PK, AI)
- `name` (VARCHAR 150)
- `email` (VARCHAR 150, UNIQUE)
- `phone` (VARCHAR 25, UNIQUE)
- `password` (VARCHAR 255)
- `role` (ENUM: `petani`, `pengepul`, `pedagang`, `gudang`, `admin`, INDEX)
- `can_sell` (BOOLEAN, default `false` — untuk Pengepul/Pedagang yang menjual kembali)
- `verification_status` (ENUM: `pending`, `verified`, `rejected`, default `pending`, INDEX)
- `email_verified_at` (TIMESTAMP, nullable)
- `remember_token` (VARCHAR 100, nullable)
- `created_at`, `updated_at`, `deleted_at` (TIMESTAMP)

### 2. `user_profiles`
Menyimpan detail profil usaha dan lokasi di Pamekasan / Madura.
- `id` (BIGINT UNSIGNED PK, AI)
- `user_id` (BIGINT UNSIGNED FK -> `users.id` ON DELETE CASCADE, UNIQUE)
- `business_name` (VARCHAR 180, nullable)
- `whatsapp_number` (VARCHAR 25, nullable)
- `avatar_path` (VARCHAR 255, nullable)
- `address` (TEXT, nullable)
- `kecamatan` (VARCHAR 100, nullable, INDEX)
- `kabupaten` (VARCHAR 100, default `'Kabupaten Pamekasan'`)
- `business_description` (TEXT, nullable)
- `verified_by` (BIGINT UNSIGNED FK -> `users.id`, nullable)
- `verified_at` (TIMESTAMP, nullable)
- `created_at`, `updated_at`

### 3. `categories`
Kategori jenis tembakau (misal: Tembakau Gunung, Tembakau Sawah, Tembakau Tegal, Rajangan Halus, dll.).
- `id` (BIGINT UNSIGNED PK, AI)
- `name` (VARCHAR 120)
- `slug` (VARCHAR 140, UNIQUE)
- `description` (TEXT, nullable)
- `is_active` (BOOLEAN, default `true`)
- `created_at`, `updated_at`, `deleted_at`

### 4. `products`
Data produk tembakau yang dipasarkan (SoftDeletes).
- `id` (BIGINT UNSIGNED PK, AI)
- `user_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `category_id` (BIGINT UNSIGNED FK -> `categories.id`, INDEX)
- `name` (VARCHAR 180, INDEX)
- `slug` (VARCHAR 200, UNIQUE)
- `tobacco_type` (VARCHAR 100, INDEX)
- `variety` (VARCHAR 100, nullable)
- `grade` (VARCHAR 50, INDEX — misal: Grade A, Grade B, Super, Campuran)
- `weight` (DECIMAL 10,2 — berat per kemasan/lot)
- `weight_unit` (ENUM: `kg`, `kuintal`, `ton`, default `'kg'`)
- `initial_price` (DECIMAL 15,2 — harga awal per kg)
- `stock` (DECIMAL 12,2 — stok tersedia dalam satuan berat)
- `origin_kecamatan` (VARCHAR 100, INDEX)
- `origin_location` (VARCHAR 200)
- `description` (TEXT)
- `status` (ENUM: `draft`, `active`, `sold_out`, `archived`, default `'active'`, INDEX)
- `views_count` (UNSIGNED INTEGER, default 0)
- `published_at` (TIMESTAMP, nullable)
- `created_at`, `updated_at`, `deleted_at`

### 5. `product_images`
Galeri foto produk tembakau.
- `id` (BIGINT UNSIGNED PK, AI)
- `product_id` (BIGINT UNSIGNED FK -> `products.id` ON DELETE CASCADE, INDEX)
- `image_path` (VARCHAR 255)
- `is_primary` (BOOLEAN, default `false`)
- `sort_order` (TINYINT UNSIGNED, default 0)
- `created_at`, `updated_at`

### 6. `offers`
Menyimpan penawaran harga dari pembeli kepada penjual (SoftDeletes).
- `id` (BIGINT UNSIGNED PK, AI)
- `offer_code` (VARCHAR 40, UNIQUE)
- `product_id` (BIGINT UNSIGNED FK -> `products.id`, INDEX)
- `seller_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `buyer_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `initial_price` (DECIMAL 15,2 — snapshot harga produk saat penawaran dibuat)
- `offered_price` (DECIMAL 15,2 — harga penawaran terbaru)
- `quantity` (DECIMAL 12,2 — jumlah pembelian)
- `notes` (TEXT, nullable)
- `status` (ENUM: `pending`, `accepted`, `rejected`, `counter_offer`, `expired`, `cancelled`, default `'pending'`, INDEX)
- `last_offered_by` (BIGINT UNSIGNED FK -> `users.id`)
- `offered_at` (TIMESTAMP)
- `expires_at` (TIMESTAMP, nullable)
- `responded_at` (TIMESTAMP, nullable)
- `created_at`, `updated_at`, `deleted_at`

### 7. `offer_histories`
Audit trail setiap perubahan harga/status penawaran dan counter-offer.
- `id` (BIGINT UNSIGNED PK, AI)
- `offer_id` (BIGINT UNSIGNED FK -> `offers.id` ON DELETE CASCADE, INDEX)
- `actor_id` (BIGINT UNSIGNED FK -> `users.id`)
- `action` (ENUM: `created`, `counter`, `accepted`, `rejected`, `cancelled`, `expired`)
- `price` (DECIMAL 15,2)
- `quantity` (DECIMAL 12,2)
- `notes` (TEXT, nullable)
- `created_at`, `updated_at`

### 8. `conversations`
Ruang percakapan negosiasi yang terikat pada produk, penjual, pembeli, dan penawaran.
- `id` (BIGINT UNSIGNED PK, AI)
- `product_id` (BIGINT UNSIGNED FK -> `products.id`, INDEX)
- `offer_id` (BIGINT UNSIGNED FK -> `offers.id`, nullable, INDEX)
- `seller_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `buyer_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `last_message_at` (TIMESTAMP, nullable, INDEX)
- `created_at`, `updated_at`
- `UNIQUE (product_id, seller_id, buyer_id)`

### 9. `messages`
Pesan dalam percakapan negosiasi.
- `id` (BIGINT UNSIGNED PK, AI)
- `conversation_id` (BIGINT UNSIGNED FK -> `conversations.id` ON DELETE CASCADE, INDEX)
- `sender_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `message_type` (ENUM: `text`, `offer_update`, `system`, default `'text'`)
- `body` (TEXT)
- `offered_price` (DECIMAL 15,2, nullable)
- `read_at` (TIMESTAMP, nullable)
- `created_at`, `updated_at`

### 10. `orders`
Pesanan yang terbentuk setelah penawaran disepakati (SoftDeletes).
- `id` (BIGINT UNSIGNED PK, AI)
- `order_code` (VARCHAR 40, UNIQUE)
- `offer_id` (BIGINT UNSIGNED FK -> `offers.id`, UNIQUE)
- `product_id` (BIGINT UNSIGNED FK -> `products.id`, INDEX)
- `seller_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `buyer_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `agreed_price` (DECIMAL 15,2 — snapshot harga disepakati)
- `quantity` (DECIMAL 12,2 — snapshot jumlah disepakati)
- `total_amount` (DECIMAL 16,2 — `agreed_price * quantity`)
- `status` (ENUM: `menunggu_konfirmasi`, `disetujui`, `diproses`, `siap_dikirim`, `selesai`, `dibatalkan`, default `'menunggu_konfirmasi'`, INDEX)
- `seller_confirmed_at` (TIMESTAMP, nullable)
- `buyer_confirmed_at` (TIMESTAMP, nullable)
- `shipping_notes` (TEXT, nullable)
- `cancelled_reason` (TEXT, nullable)
- `created_at`, `updated_at`, `deleted_at`

### 11. `transactions`
Pencatatan pembayaran langsung (kesepakatan penjual & pembeli, tanpa klaim payment gateway) dan bukti penyelesaian (SoftDeletes).
- `id` (BIGINT UNSIGNED PK, AI)
- `transaction_code` (VARCHAR 40, UNIQUE)
- `order_id` (BIGINT UNSIGNED FK -> `orders.id`, UNIQUE)
- `seller_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `buyer_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `agreed_price` (DECIMAL 15,2 — snapshot harga)
- `quantity` (DECIMAL 12,2 — snapshot jumlah)
- `total_amount` (DECIMAL 16,2 — snapshot total)
- `payment_method` (ENUM: `tunai`, `transfer_langsung`, `tempo_kesepakatan`, default `'tunai'`)
- `payment_status` (ENUM: `belum_bayar`, `menunggu_verifikasi`, `lunas`, `dibatalkan`, default `'belum_bayar'`, INDEX)
- `payment_proof_path` (VARCHAR 255, nullable)
- `completion_proof_path` (VARCHAR 255, nullable)
- `notes` (TEXT, nullable)
- `paid_at` (TIMESTAMP, nullable)
- `completed_at` (TIMESTAMP, nullable)
- `created_at`, `updated_at`, `deleted_at`

### 12. `reviews`
Ulasan dua arah (pembeli -> penjual dan penjual -> pembeli) setelah order `selesai`.
- `id` (BIGINT UNSIGNED PK, AI)
- `order_id` (BIGINT UNSIGNED FK -> `orders.id`, INDEX)
- `reviewer_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `reviewee_id` (BIGINT UNSIGNED FK -> `users.id`, INDEX)
- `rating` (TINYINT UNSIGNED — validasi 1..5)
- `comment` (TEXT, nullable)
- `created_at`, `updated_at`
- `UNIQUE (order_id, reviewer_id)`

### 13. `notifications`
Notifikasi aktivitas aplikasi pada dashboard pengguna.
- `id` (BIGINT UNSIGNED PK, AI)
- `user_id` (BIGINT UNSIGNED FK -> `users.id` ON DELETE CASCADE, INDEX)
- `type` (VARCHAR 60, INDEX — `offer_new`, `offer_accepted`, `offer_rejected`, `offer_counter`, `message_new`, `order_new`, `order_confirmed`, `transaction_completed`)
- `title` (VARCHAR 160)
- `message` (TEXT)
- `action_url` (VARCHAR 255, nullable)
- `read_at` (TIMESTAMP, nullable, INDEX)
- `created_at`, `updated_at`
