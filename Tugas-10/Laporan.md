# Laporan Tugas Pertemuan 12 — Pengaturan Toko, Kategori, Manajemen Stok & Riwayat Pesanan ShopEase

| Keterangan | Detail |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Topik** | Pertemuan 12 — Lanjutan ShopEase (Pengaturan Toko, Kategori, Manajemen Stok & Riwayat Pesanan) |
| **Nama** | Raihan Rasyid Ramadhan |
| **NRP** | 5025241224 |
| **Kelas** | PBKK D |
| **Pertemuan** | 12 |
| **Environment** | PHP `8.5.13` · Composer · CodeIgniter `4.7.7` · MariaDB `11.4.14` (MySQLi) · SQLite3 (PHPUnit `10.5.67`) |

---

## Daftar Isi

1. [Ringkasan Pengembangan Pertemuan 12](#1-ringkasan-pengembangan-pertemuan-12)
2. [Perubahan Skema Database (Migration & Seeder)](#2-perubahan-skema-database-migration--seeder)
   - [2.1 Tabel `store_settings`](#21-tabel-store_settings)
   - [2.2 Tabel `stock_movements`](#22-tabel-stock_movements)
   - [2.3 Diagram Relasi (ERD Lanjutan)](#23-diagram-relasi-erd-lanjutan)
3. [Implementasi 4 Modul Utama](#3-implementasi-4-modul-utama)
   - [3.1 Modul Pengaturan Toko (`/admin/settings`)](#31-modul-pengaturan-toko-adminsettings)
   - [3.2 Modul Kategori Lanjutan (`/admin/categories`)](#32-modul-kategori-lanjutan-admincategories)
   - [3.3 Modul Manajemen Stok & Audit Mutasi (`/admin/stock`)](#33-modul-manajemen-stok--audit-mutasi-adminstock)
   - [3.4 Modul Riwayat Pesanan & Cetak Invoice (`/orders` & `/orders/{id}/invoice`)](#34-modul-riwayat-pesanan--cetak-invoice-orders--ordersidinvoice)
4. [Pemetaan Route & Hak Akses RBAC](#4-pemetaan-route--hak-akses-rbac)
5. [Panduan Pengujian & Pembuktian](#5-panduan-pengujian--pembuktian)
6. [Hasil Pengujian & Verifikasi](#6-hasil-pengujian--verifikasi)

---

## 1. Ringkasan Pengembangan Pertemuan 12

Pada Tugas Pertemuan 12 ini, aplikasi toko online **ShopEase** (CodeIgniter 4.7.7) diperluas dengan **4 modul operasional terintegrasi** tanpa memutus fungsionalitas katalog, keranjang, checkout, maupun sistem autentikasi Pertemuan 11:

| No | Modul | Fitur Utama yang Ditambahkan |
| :-: | --- | --- |
| 1 | **Pengaturan Toko** | Tabel `store_settings` + `StoreSettingService` + `Admin\SettingController` untuk mengatur identitas toko (nama, tagline, email, telepon, alamat), **ambang peringatan stok menipis**, **tarif ongkir dinamis** (`hemat`, `reguler`, `ekspres`), dan **rekening transfer bank manual** secara langsung dari dashboard admin. |
| 2 | **Kategori (Lanjutan)** | Peningkatan `/admin/categories` dengan pencarian nama & deskripsi, filter status (**Aktif** / **Nonaktif**), kolom **Total Stok** agregat per kategori, serta tautan cepat jumlah produk menuju daftar produk terfilter kategori (`/admin/products?category_id={id}`). |
| 3 | **Manajemen Stok** | Tabel audit `stock_movements` + `StockService` + `Admin\StockController` (`/admin/stock`) dengan 4 kartu KPI, filter produk habis/menipis/aman berdasarkan ambang dinamis toko, formulir penyesuaian cepat **Restock (`in`)**, **Pengurangan (`out`)**, dan **Stok Opname (`adjustment`)** dalam transaksi database, serta pencatatan **mutasi otomatis** saat checkout (`out`) dan pembatalan pesanan (`return`). |
| 4 | **Riwayat Pesanan & Invoice** | Peningkatan `/orders` customer dengan 4 kartu ringkasan status, pencarian nomor pesanan (`q`), filter status pesanan & status pembayaran, serta halaman **Cetak Invoice / Nota Pesanan** (`/orders/{id}/invoice` untuk pemilik pesanan dengan proteksi 403, dan `/admin/orders/{id}/invoice` untuk admin/operator) yang mendukung `@media print`. |

---

## 2. Perubahan Skema Database (Migration & Seeder)

Migrasi baru ditambahkan pada `app/Database/Migrations/2026-11-12-000002_CreateStoreSettingsAndStockLogs.php` bersama seeder `app/Database/Seeds/Week12Seeder.php`, sehingga total tabel aktif pada `db_shopease` menjadi **13 tabel**.

### 2.1 Tabel `store_settings`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `INT UNSIGNED` (PK, AI) | Identitas unik baris pengaturan |
| `setting_key` | `VARCHAR(80)` (UNIQUE) | Kunci pengaturan (`store_name`, `shipping_reguler`, `low_stock_threshold`, `bank_primary_number`, dll.) |
| `setting_value` | `TEXT` (NULL) | Nilai pengaturan aktif |
| `updated_by` | `INT UNSIGNED` (FK -> `users.id`, NULL) | ID administrator terakhir yang mengubah pengaturan |
| `updated_at` | `DATETIME` (NULL) | Waktu pembaruan terakhir |

### 2.2 Tabel `stock_movements`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `INT UNSIGNED` (PK, AI) | Identitas unik catatan mutasi |
| `product_id` | `INT UNSIGNED` (FK -> `products.id`) | Produk yang mengalami perubahan stok |
| `order_id` | `INT UNSIGNED` (FK -> `orders.id`, NULL) | Referensi pesanan jika mutasi berasal dari checkout / pembatalan |
| `movement_type` | `VARCHAR(20)` | Jenis mutasi: `in` (restock), `out` (keluar/checkout), `return` (pengembalian batal), `adjustment` (stok opname) |
| `quantity_change` | `INT` | Selisih perubahan stok bertanda (`+N` atau `-N`) |
| `stock_before` | `INT` | Jumlah stok sebelum transaksi |
| `stock_after` | `INT` | Jumlah stok sesudah transaksi |
| `note` | `VARCHAR(255)` (NULL) | Keterangan / alasan perubahan stok |
| `created_by` | `INT UNSIGNED` (FK -> `users.id`, NULL) | Pengguna/admin yang memicu mutasi |
| `created_at` | `DATETIME` | Timestamp pencatatan mutasi |

### 2.3 Diagram Relasi (ERD Lanjutan)

```mermaid
erDiagram
    USERS ||--o{ STORE_SETTINGS : "memperbarui"
    PRODUCTS ||--o{ STOCK_MOVEMENTS : "mencatat_mutasi"
    ORDERS ||--o{ STOCK_MOVEMENTS : "memicu_mutasi"
    USERS ||--o{ STOCK_MOVEMENTS : "pelaksana"
    CATEGORIES ||--o{ PRODUCTS : "mengelompokkan"

    STORE_SETTINGS {
        int id PK
        string setting_key UK
        text setting_value
        int updated_by FK
        datetime updated_at
    }
    STOCK_MOVEMENTS {
        int id PK
        int product_id FK
        int order_id FK
        string movement_type
        int quantity_change
        int stock_before
        int stock_after
        string note
        int created_by FK
        datetime created_at
    }
    PRODUCTS {
        int id PK
        int category_id FK
        string name
        decimal price
        int stock
        string status
    }
    ORDERS {
        int id PK
        int user_id FK
        string order_number UK
        decimal shipping_cost
        decimal total
        string order_status
    }
```

Eksekusi migrasi & seeder pada MariaDB `db_shopease`:
```powershell
php spark migrate
php spark db:seed Week12Seeder
```

---

## 3. Implementasi 4 Modul Utama

### 3.1 Modul Pengaturan Toko (`/admin/settings`)

* **Service (`app/Services/StoreSettingService.php`)**: Menyediakan mekanisme *in-memory cache*, fallback aman ke `Config\ShopEase`, serta helper domain `getShippingOptions()`, `getBankAccounts()`, `getLowStockThreshold()`, dan `saveSettings()`.
* **Integrasi Menyeluruh**:
  * **Storefront & Admin Layout (`layouts/frontend.php`, `layouts/admin.php`)**: Nama toko, tagline, email, dan nomor telepon pada footer dibaca langsung melalui helper `store_setting()`.
  * **Checkout & `OrderService::resolveShippingOption()`**: Ongkos kirim `hemat`, `reguler`, dan `ekspres` dihitung di sisi server berdasarkan tarif aktif di `store_settings`, sedangkan pesanan lama tetap mempertahankan snapshot `shipping_cost`.
  * **Instruksi Transfer (`OrderController::show`)**: Daftar rekening tujuan diambil dinamis dari `StoreSettingService::getBankAccounts()`.
  * **Dashboard & Manajemen Stok**: Ambang peringatan **Stok Menipis** mengikuti `low_stock_threshold`.

### 3.2 Modul Kategori Lanjutan (`/admin/categories`)

* **`Admin\CategoryController::index()`** diperluas dengan subquery agregat `product_count` dan `total_stock`, pencarian multi-kolom (`name` dan `description`), serta filter status `active` / `inactive`.
* **View (`app/Views/admin/categories/index.php`)** menampilkan kolom **Total Stok (unit)**, dropdown filter status, tombol reset filter, dan badge jumlah produk yang dapat diklik langsung menuju `/admin/products?category_id={id}`.
* Proteksi integritas data tetap dijaga: kategori yang masih memiliki produk tidak dapat dihapus secara fisik (hanya dapat dinonaktifkan).

### 3.3 Modul Manajemen Stok & Audit Mutasi (`/admin/stock`)

* **Service (`app/Services/StockService.php`)**:
  * `adjustStock()` menjalankan pembaruan stok secara atomik di dalam transaksi database (`SELECT ... FOR UPDATE` pada MySQLi/MariaDB), mencegah stok bernilai negatif, menolak perubahan nol, dan otomatis menyisipkan baris audit ke `stock_movements`.
  * `logOrderMovement()` dipanggil langsung di dalam DB transaction `OrderService`:
    * Saat **checkout** (`createOrderFromCart`): mencatat mutasi `out` dengan referensi `order_id` & nomor pesanan.
    * Saat **pembatalan pesanan** (`cancelUnpaidByCustomer` atau `updateFulfillment` ke `cancelled`): mencatat mutasi `return` saat stok dikembalikan.
* **View (`app/Views/admin/stock/index.php`)**: Menampilkan 4 KPI card (Total SKU, Total Unit, Stok Menipis sesuai ambang toko, Stok Habis), filter pencarian/kategori/kondisi stok, formulir penyesuaian cepat per baris (`Restock (+)`, `Kurangi (-)`, `Opname (=)`), serta tabel **Riwayat Mutasi Stok** lengkap dengan badge jenis mutasi, selisih, stok sebelum -> sesudah, tautan pesanan, dan nama pelaksana.

### 3.4 Modul Riwayat Pesanan & Cetak Invoice (`/orders` & `/orders/{id}/invoice`)

* **Riwayat Pesanan Customer (`OrderController::index` & `frontend/orders/index.php`)**:
  * Menampilkan 4 kartu ringkasan: **Total Pesanan**, **Menunggu Bayar / Verifikasi**, **Diproses & Dikirim**, dan **Selesai**.
  * Filter pencarian nomor pesanan (`q`), filter `status` pesanan, dan filter `payment_status`.
* **Invoice / Nota Pesanan (`frontend/orders/invoice.php`)**:
  * Menampilkan header identitas toko dinamis dari `store_settings`, nomor & tanggal pesanan, alamat penerima, status pembayaran/pengiriman & nomor resi, tabel snapshot item + subtotal + ongkir + total, serta tombol **Cetak / Simpan PDF** (`window.print()`) dengan aturan CSS `@media print` yang menyembunyikan tombol navigasi saat dicetak.
  * Dilindungi otorisasi ketat: `/orders/{id}/invoice` hanya boleh diakses oleh pemilik pesanan (customer lain menerima **HTTP 403 Forbidden**), sedangkan `/admin/orders/{id}/invoice` dapat diakses oleh `admin` dan `operator`.

---

## 4. Pemetaan Route & Hak Akses RBAC

| Metode & Route | Controller | Filter / Izin Akses | Fungsi |
| --- | --- | --- | --- |
| `GET /admin/settings` | `Admin\SettingController::index` | `role:admin` | Halaman Pengaturan Toko |
| `POST /admin/settings/update` | `Admin\SettingController::update` | `role:admin` + CSRF | Simpan perubahan pengaturan toko |
| `GET /admin/categories` | `Admin\CategoryController::index` | `role:admin` | Daftar kategori + filter status + total stok |
| `GET /admin/stock` | `Admin\StockController::index` | `role:admin` | Dashboard Manajemen Stok & Riwayat Mutasi |
| `POST /admin/stock/(:num)/adjust` | `Admin\StockController::adjust/$1` | `role:admin` + CSRF | Restock, pengurangan manual, atau stok opname |
| `GET /orders` | `OrderController::index` | `role:customer` | Riwayat pesanan customer + ringkasan & filter |
| `GET /orders/(:num)/invoice` | `OrderController::invoice/$1` | `role:customer` + owner check | Cetak Invoice pesanan milik sendiri (`403` jika milik orang lain) |
| `GET /admin/orders/(:num)/invoice` | `Admin\OrderController::invoice/$1` | `role:admin,operator` | Cetak Invoice pesanan dari panel operasional |

---

## 5. Panduan Pengujian & Pembuktian

```

### A. Pengujian Manual di Browser (`http://localhost:8081`)

1. **Pengaturan Toko**: Login sebagai Admin (`admin@shopease.test` / `Admin123!`), buka `/admin/settings`, ubah tarif ongkir Reguler atau nama toko -> simpan -> cek perubahan tampil pada footer etalase dan halaman `/checkout`.
2. **Kategori Lanjutan**: Buka `/admin/categories`, uji filter **Aktif** / **Nonaktif**, periksa kolom **Total Stok**, dan klik badge jumlah produk untuk membuka produk pada kategori tersebut.
3. **Manajemen Stok & Mutasi**: Buka `/admin/stock`, lakukan **Restock (+)**, **Kurangi (-)**, dan **Opname (=)** pada satu produk -> pastikan angka stok berubah dan baris baru muncul otomatis di tabel **Riwayat Mutasi Stok**. Uji pula pengurangan melebihi stok untuk memastikan sistem menolak stok negatif.
4. **Riwayat Pesanan & Invoice**: Login sebagai Customer (`budi@shopease.test` / `Customer123!`), buka `/orders`, uji pencarian nomor pesanan & filter status, lalu klik **Invoice** (`/orders/1/invoice`) dan tekan **Cetak / Simpan PDF**.
5. **Uji RBAC (403)**: Saat masih login sebagai Customer, akses `/admin/settings` dan `/admin/stock` -> pastikan muncul halaman **403 Forbidden**.
6. **Cek Database MariaDB (`open-db.bat`)**: Jalankan `SHOW TABLES;`, `SELECT setting_key, setting_value FROM store_settings;`, dan `SELECT id, product_id, movement_type, quantity_change, stock_before, stock_after FROM stock_movements ORDER BY id DESC LIMIT 10;`.

---

## 6. Hasil Pengujian & Verifikasi

### A. Hasil Automated Test (`PHPUnit 10.5.67`)

Seluruh **5 suite pengujian** (termasuk suite baru `Week12StoreStockOrderTest`) lulus **100%** dengan total **36 tests, 219 assertions**:

```text
Week12Store Stock Order (Tests\Feature\Week12StoreStockOrder)
 ✔ Admin can update store settings and dynamic shipping applies to checkout
 ✔ Customer and operator receive 403 on settings and stock pages
 ✔ Category filter by status shows correct rows
 ✔ Admin stock adjustments update stock and record audit movements
 ✔ Checkout and cancellation automatically log stock movements
 ✔ Customer order history filters and invoice rbac work

Authentication System (Tests\Feature\AuthenticationSystem) ........... 10/10 PASS
Checkout And Order Lifecycle (Tests\Feature\CheckoutAndOrderLifecycle) 5/5 PASS
Order Service Unit (Tests\Unit\OrderServiceUnit) ..................... 7/7 PASS
Security And Rbac (Tests\Feature\SecurityAndRbac) .................... 8/8 PASS

OK (36 tests, 219 assertions)
```

### B. Hasil Verifikasi Live HTTP (`http://localhost:8081`)

| Endpoint & Peran | Hasil HTTP | Verifikasi Konten | Status |
| --- | :-: | --- | :-: |
| `GET /admin/settings` (Admin) | `200 OK` | Form Identitas, Ongkir Dinamis, Ambang Stok, Rekening Bank | **PASS** |
| `GET /admin/stock` (Admin) | `200 OK` | 4 KPI Stok, Penyesuaian Cepat, Riwayat Mutasi Stok | **PASS** |
| `GET /admin/categories?status=active` (Admin) | `200 OK` | Filter Status + Kolom Total Stok + Link Produk | **PASS** |
| `GET /admin/orders/1/invoice` (Admin) | `200 OK` | Halaman Invoice Operasional dengan Header Toko Dinamis | **PASS** |
| `GET /orders` (Customer) | `200 OK` | 4 Kartu Ringkasan, Search/Filter, Tombol Detail & Invoice | **PASS** |
| `GET /orders/1/invoice` (Customer Pemilik) | `200 OK` | Nota/Invoice Siap Cetak (`@media print`) | **PASS** |
| `GET /admin/settings` & `/admin/stock` (Customer) | `403 Forbidden` | Diblokir oleh `RoleFilter` (`role:admin`) | **PASS** |

### C. Lampiran Tangkapan Layar Halaman Web & CLI (Pertemuan 12)

1. **Halaman Pengaturan Toko (`/admin/settings`) — Identitas, Ongkir Dinamis & Rekening Bank**
<img width="3828" height="2124" alt="image" src="https://github.com/user-attachments/assets/e4192012-76d3-45fc-ad54-de75469e03db" />


2. **Halaman Manajemen Kategori Lanjutan (`/admin/categories`) — Filter Status & Total Stok**
<img width="3837" height="1992" alt="image" src="https://github.com/user-attachments/assets/2f99f482-6f2a-4ccb-9511-6d9bf8b91654" />


3. **Halaman Manajemen Stok (`/admin/stock`) — KPI Stok & Penyesuaian Cepat (Restock / Kurangi / Opname)**
<img width="1600" height="879" alt="image" src="https://github.com/user-attachments/assets/35163758-d6ac-49d5-a793-b56ac1f074b4" />


4. **Tabel Riwayat Mutasi Stok (`/admin/stock`) — Log Audit Manual & Otomatis Pesanan**
<img width="3837" height="2118" alt="image" src="https://github.com/user-attachments/assets/24d8daf0-bfff-489f-b90f-5a200943575d" />


5. **Halaman Riwayat Pesanan Customer (`/orders`) — Kartu Ringkasan, Pencarian & Filter**
 <img width="3837" height="2121" alt="image" src="https://github.com/user-attachments/assets/0c2444ee-07f1-474f-80b4-6b853a9d5708" />


6. **Halaman Cetak Invoice Pesanan (`/orders/{id}/invoice`)**
<img width="3837" height="2127" alt="image" src="https://github.com/user-attachments/assets/042297d5-55a3-47cc-a8d8-0ad01606b558" />


---
