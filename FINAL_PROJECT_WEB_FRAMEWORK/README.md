# FINAL PROJECT WEB FRAMEWORK - ManganRek (FOODORDER)

**ManganRek (FOODORDER)** adalah restoran dengan konsep hidangan dan minuman dari berbagai negara (*Satu restoran, banyak cita rasa dunia*) dengan identitas hangat khas Jawa Timur, dilengkapi aplikasi pemesanan sendiri berbasis **CodeIgniter 4**, **PHP 8**, **MySQL**, **Bootstrap 5**, dan **JavaScript**.

- **Tiga Cara Pesan:** **Delivery Order** (diantar ke rumah), **Online Order** (pesan dulu, ambil sendiri), dan **Dine In** (makan di tempat + Scan QR Meja).
- **Booking Tempat ber-DP:** Reservasi meja *Indoor AC*, *Outdoor Taman*, dan *VIP Private Room* dengan kesepakatan DP (Down Payment) yang diverifikasi kasir.

---

## Struktur Folder Pengumpulan

```text
FINAL_PROJECT_WEB_FRAMEWORK/
├── 01_SOURCE_CODE/
│   └── foodorder/                  # Source code lengkap aplikasi CodeIgniter 4
├── 02_DATABASE/
│   ├── database.sql                # Skema 6 tabel berelasi + seed data MySQL
│   └── ERD.png                     # Entity Relationship Diagram
├── 03_DOKUMENTASI/
│   ├── DOKUMENTASI_SISTEM.md       # Analisis kebutuhan & dokumentasi teknis
│   ├── UseCase.png                 # Use Case Diagram (3 Role)
│   ├── ActivityDiagram.png         # Activity Diagram alur pemesanan
│   └── Screenshot/                 # Tangkapan layar tampilan Desktop & Mobile
├── 04_LAPORAN/
│   ├── Laporan_Final_Project.pdf   # Laporan Final Project lengkap (BAB I - VI)
│   └── Laporan_Final_Project.md    # Versi sumber Markdown laporan
├── 05_VIDEO_DEMO/
│   └── PANDUAN_VIDEO_DEMO.md       # Skenario demo 5-10 menit (letakkan Video_Demo.mp4 di sini)
└── README.md
```

---

## Fitur Utama Aplikasi

| Modul | Hak Akses | Fitur |
|---|---|---|
| **Katalog Menu** | Publik / Semua | Daftar menu, pencarian, filter kategori, urutkan harga/nama, detail menu |
| **Autentikasi & Profil** | Semua | Login, Register Customer, Logout, Ubah Profil & Password, proteksi CSRF |
| **Keranjang & Checkout** | Customer | Keranjang di DB (`carts`), stepper `- 1 +`, varian & add-on, voucher, checkout **Delivery Order / Online Order / Dine In**, potong stok otomatis |
| **Booking Tempat (DP)** | Publik & Customer | Reservasi meja (Indoor, Outdoor, VIP) dengan nominal & metode DP yang disepakati, verifikasi DP & nomor meja oleh Kasir/Admin |
| **Tracking Pesanan** | Customer | Riwayat pesanan, filter status, stepper pelacakan 4 tahap, batalkan pesanan (stok kembali otomatis) |
| **Dashboard** | Admin & Kasir | KPI omzet & pesanan, grafik pendapatan 7 hari (Chart.js), status pesanan, peringatan stok menipis |
| **Kelola Pesanan** | Admin & Kasir | Daftar & filter pesanan, ubah status pesanan & pembayaran, cetak struk/nota |
| **Laporan Transaksi** | Admin & Kasir | Filter rentang tanggal/status/metode bayar, ringkasan KPI, menu terlaris, Export CSV (Excel) & Cetak PDF |
| **CRUD Master Data** | Khusus Admin | CRUD Kategori, CRUD Menu (+ upload gambar), CRUD Pengguna & Role |

---

## Petunjuk Instalasi & Menjalankan Aplikasi

### Prasyarat
- **PHP >= 8.2** dengan ekstensi `intl`, `mbstring`, `mysqli`, `json`, `curl` aktif di `php.ini`
- **Composer**
- **MySQL 8.0+ / MariaDB 10.4+** (dapat menggunakan XAMPP atau Laragon)

### Langkah Instalasi
1. **Siapkan Database MySQL**
   - Jalankan layanan MySQL (misalnya melalui XAMPP Control Panel / Laragon).
   - Buka phpMyAdmin atau MySQL CLI, lalu impor file `02_DATABASE/database.sql`.
   - File tersebut otomatis membuat database `foodorder_db`, 6 tabel berelasi, dan data awal (akun demo, kategori, 12 menu, serta 6 transaksi contoh).

2. **Konfigurasi Environment**
   - Masuk ke folder proyek:
     ```bash
     cd 01_SOURCE_CODE/foodorder
     ```
   - Jika belum ada `.env`, salin dari `.env.example` dan sesuaikan kredensial MySQL Anda:
     ```ini
     database.default.hostname = localhost
     database.default.database = foodorder_db
     database.default.username = root
     database.default.password =
     database.default.DBDriver = MySQLi
     database.default.port = 3306
     ```
   - *(Opsional)* Jika ingin migrasi ulang dari CodeIgniter 4:
     ```bash
     php spark migrate --all
     php spark db:seed FoodOrderSeeder
     ```

3. **Install Dependensi (jika folder `vendor/` belum ada)**
   ```bash
   composer install
   ```

4. **Jalankan Server Lokal**
   ```bash
   php spark serve
   ```
   *(Catatan: Jika ekstensi `intl` belum diaktifkan di `php.ini` global, jalankan `php -d extension=intl spark serve` atau hilangkan tanda `;` pada `;extension=intl` di `php.ini`.)*

5. **Buka di Browser**
   Akses `http://localhost:8080`

---

## Akun Demo (Multi-Role)

| Role | Email | Password | Akses |
|---|---|---|---|
| **Admin** | `admin@foodorder.id` | `admin123` | Penuh (Dashboard, Pesanan, Laporan, CRUD Kategori, Menu, User) |
| **Kasir / Staff** | `kasir@foodorder.id` | `kasir123` | Operasional (Dashboard, Kelola Pesanan, Cetak Struk, Laporan) |
| **Customer** | `budi@foodorder.id` | `customer123` | Katalog, Keranjang, Checkout, Tracking & Riwayat Pesanan |
| **Customer 2** | `siti@foodorder.id` | `customer123` | Katalog, Keranjang, Checkout, Tracking & Riwayat Pesanan |

---

## Menjalankan Pengujian Otomatis (PHPUnit)

```bash
cd 01_SOURCE_CODE/foodorder
vendor\bin\phpunit tests/feature/FoodOrderTest.php
```
Seluruh **6 skenario uji (80 assertion)** mencakup katalog, autentikasi, otorisasi 3 role, CRUD master, checkout & stok, pembatalan pesanan, struk, dan ekspor laporan CSV.
