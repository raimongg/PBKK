# LAPORAN PENGEMBANGAN APLIKASI WEB TIKETIN
**Platform Pemesanan & Manajemen Tiket Konser dan Pertunjukan Berbasis CodeIgniter 4 dan MySQL**

| Keterangan | Detail |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Topik** | Pertemuan 14 — Pengembangan Aplikasi Pendaftaran konser TIKETIN |
| **Nama** | Raihan Rasyid Ramadhan : 5025241224 |
| **Nama** | Muhammad Daffa Ramadhan : 5025241216 |

| **Kelas** | PBKK D |
| **Environment** | PHP `8.5.13` · Composer `2.11.3` · CodeIgniter `4.7.6` · SQLite3 / MySQLi |

---

## 1. Gambaran Umum Aplikasi

**TIKETIN** dikembangkan sebagai platform pemesanan dan manajemen tiket berbasis web dengan arsitektur **client-server** menggunakan **CodeIgniter 4** sebagai framework backend (pola MVC) dan **MySQL** sebagai basis data relasional. Pada versi awal, sistem mendukung struktur 5 jenis tiket:
1. **Tiket konser dan pertunjukan**
2. Tiket seminar dan workshop

Untuk mendukung operasional acara dari awal hingga hari pelaksanaan, TIKETIN membagi akses ke dalam **4 peran pengguna**:
- **Customer:** mencari konser, memilih tiket, melakukan checkout & pembayaran, serta menerima E-Ticket (QR Code).
- **Event Organizer:** membuat dan mengelola acara konser, mengatur kategori & kuota tiket, memantau peserta, serta melihat laporan penjualan.
- **Admin Sistem:** mengelola pengguna dan peran, memverifikasi akun organizer, memantau seluruh transaksi, memproses refund, serta mengatur konfigurasi sistem.
- **Ticket Officer:** petugas lapangan yang memindai QR Code E-Ticket, memvalidasi keaslian tiket, melakukan check-in peserta, dan memantau rekap kehadiran.

---

## 2. Struktur Proyek dan Database

### 2.1 Struktur Proyek CodeIgniter 4

```text
tiketin-ci4/
├── app/
│   ├── Config/
│   │   ├── App.php                          # Konfigurasi baseURL, timezone (Asia/Jakarta)
│   │   ├── Database.php                     # Konfigurasi koneksi database MySQLi / SQLite3
│   │   ├── Filters.php                      # Registrasi filter akses 4 peran (auth, admin, organizer, officer)
│   │   └── Routes.php                       # Definisi seluruh rute publik, API webhook, dan 4 portal peran
│   ├── Controllers/
│   │   ├── HomeController.php               # Beranda, katalog konser, dan detail acara
│   │   ├── AuthController.php               # Login, registrasi Customer/Organizer, dan logout
│   │   ├── OrderController.php              # Checkout review, pemesanan, pembayaran, riwayat, & E-Ticket
│   │   ├── PaymentWebhookController.php     # Endpoint callback webhook Payment Gateway (/api/payment/webhook)
│   │   ├── Admin/                           # Modul Admin (Dashboard, Event, TicketType, Order/Refund, Payment, User/Organizer, Checkin, Report, Setting)
│   │   ├── Organizer/                       # Modul Organizer (Dashboard, Event, TicketType, Attendee, Report)
│   │   └── Officer/
│   │       └── ScannerController.php        # Scan QR Code, validasi 3-cek, check-in, & rekap kehadiran
│   ├── Database/
│   │   ├── Migrations/
│   │   │   └── 2026-12-02-000001_CreateTiketinTables.php
│   │   └── Seeds/
│   │       └── TiketinSeeder.php            # Data demo 4 peran, 5 kategori, 6 konser, transaksi & E-Ticket
│   ├── Filters/                             # AuthFilter, AdminFilter, OrganizerFilter, OfficerFilter
│   ├── Helpers/
│   │   └── tiketin_helper.php               # Format Rupiah, tanggal Indonesia, badge status, generator kode unik
│   ├── Libraries/
│   │   └── OrderService.php                 # Logika atomik verifikasi bayar, terbit E-Ticket, email log, & refund
│   ├── Models/                              # 10 Model (User, EventCategory, Event, TicketType, Order, OrderItem, Payment, Eticket, EmailLog, SystemSetting)
│   └── Views/
│       ├── layouts/                         # Layout terpisah: main.php, admin.php, organizer.php, officer.php
│       ├── partials/                        # Komponen customer_stepper.php (Langkah 1-6)
│       ├── public/                          # home.php, catalog.php, detail.php
│       ├── auth/                            # login.php, register.php
│       ├── user/                            # checkout.php, orders.php, order_detail.php, eticket.php
│       ├── organizer/                       # Dashboard, event, tiket, peserta, laporan Organizer
│       ├── officer/                         # scanner.php, recap.php
│       └── admin/                           # Dashboard, event, tiket, transaksi/refund, pembayaran, pengguna, verifikasi organizer, laporan, pengaturan
├── database/
│   └── tiketin_mysql.sql                    # Skema SQL MySQL lengkap (InnoDB, 10 tabel, relasi FK)
├── public/
│   └── assets/
│       ├── css/                             # fonts.css (self-hosted WOFF2) & tiketin.css
│       ├── fonts/                           # Font lokal Syne, DM Sans, JetBrains Mono
│       ├── img/posters/                     # 6 fotografi editorial konser (concert-1.jpg - concert-6.jpg)
│       └── js/                              # qrcode-svg.js (generator QR Code offline) & motion.js
├── screenshots/                             # Folder penyimpanan tangkapan layar aplikasi untuk laporan
├── .env                                     # Konfigurasi environment & database
└── start-tiketin.bat                        # Skrip pintasan menjalankan server lokal
```

### 2.2 Struktur Database (`tiketin_db`)

Database TIKETIN terdiri dari **10 tabel relasional** yang didefinisikan pada `database/tiketin_mysql.sql` dan migrasi CodeIgniter 4:

| No | Nama Tabel | Fungsi Utama | Relasi Kunci (Foreign Key) |
|---|---|---|---|
| 1 | `users` | Menyimpan akun pengguna 4 peran (`customer`, `organizer`, `admin`, `officer`) serta status verifikasi organizer (`pending`, `verified`, `rejected`). | Primary key direferensikan oleh `events`, `orders`, `etickets` |
| 2 | `event_categories` | Menyimpan 5 jenis kategori tiket awal TIKETIN (dengan fokus aktif pada *Konser dan Pertunjukan*). | Direferensikan oleh `events.category_id` |
| 3 | `events` | Menyimpan data acara konser/pertunjukan (judul, penampil, sub-jenis, venue, kota, jadwal, poster, status). | `category_id -> event_categories.id`, `organizer_id -> users.id` |
| 4 | `ticket_types` | Menyimpan kategori tiket per konser (VVIP, VIP, Regular, Early Bird), harga, gate masuk, kuota, dan jumlah terjual. | `event_id -> events.id` |
| 5 | `orders` | Menyimpan transaksi pemesanan (kode pesanan, data pemesan, subtotal, biaya layanan, total bayar, status, serta data refund). | `user_id -> users.id`, `event_id -> events.id` |
| 6 | `order_items` | Menyimpan rincian item kategori tiket dan jumlah yang dibeli pada setiap pesanan. | `order_id -> orders.id`, `ticket_type_id -> ticket_types.id` |
| 7 | `payments` | Menyimpan data pembayaran (metode VA/QRIS/E-Wallet/Transfer Bank, kode bayar, referensi Payment Gateway, payload webhook, bukti bayar, status). | `order_id -> orders.id` |
| 8 | `etickets` | Menyimpan tiket elektronik unik (kode tiket QR, pemegang tiket, gate, status `valid`/`used`/`revoked`, serta waktu check-in). | `order_id -> orders.id`, `order_item_id -> order_items.id`, `event_id -> events.id`, `ticket_type_id -> ticket_types.id`, `user_id -> users.id` |
| 9 | `email_logs` | Mencatat log notifikasi email otomatis yang dikirim ke pengguna (penerbitan E-Ticket dan konfirmasi refund). | Terhubung ke `user_id` dan `order_id` |
| 10 | `system_settings` | Menyimpan pengaturan sistem global (nama aplikasi, biaya layanan, mode Payment Gateway, webhook secret, dan email pengirim). | Berdiri sendiri (key-value unik) |

```mermaid
erDiagram
    users ||--o{ events : "organizes"
    event_categories ||--o{ events : "categorizes"
    events ||--o{ ticket_types : "has"
    users ||--o{ orders : "places"
    events ||--o{ orders : "for"
    orders ||--o{ order_items : "contains"
    ticket_types ||--o{ order_items : "referenced_in"
    orders ||--o| payments : "paid_via"
    orders ||--o{ etickets : "generates"
    order_items ||--o{ etickets : "issues"
    orders ||--o{ email_logs : "triggers"
```

---

## 3. Fitur Aplikasi

Ringkasan fitur utama aplikasi TIKETIN berdasarkan peran pengguna:

- **Customer (Pembeli):**
  - Pencarian & penyaringan acara konser berdasarkan judul, artis, sub-jenis pertunjukan, kota, dan urutan harga/jadwal.
  - Pemilihan kategori tiket dengan tampilan sisa kuota real-time.
  - Halaman checkout pemesan dan pembayaran melalui Virtual Account, QRIS, E-Wallet, atau Transfer Bank.
  - Akses riwayat transaksi, E-Ticket digital (QR Code siap cetak/PDF), dan pratinjau email notifikasi.
- **Event Organizer (Promotor):**
  - Dashboard ringkasan omzet, tiket terjual, dan peserta yang sudah check-in.
  - Manajemen acara konser milik sendiri serta pengaturan kategori, harga, dan kuota tiket.
  - Manajemen daftar peserta per event dan laporan penjualan/kehadiran (termasuk export CSV).
- **Admin Sistem:**
  - Dashboard monitoring operasional keseluruhan platform.
  - Manajemen pengguna lintas 4 peran dan **verifikasi akun Event Organizer**.
  - Monitoring seluruh event, verifikasi pembayaran manual, serta **pengelolaan refund transaksi**.
  - Laporan penjualan periode/acara (export CSV & cetak) dan pengaturan sistem (biaya layanan, Payment Gateway, log email).
- **Ticket Officer (Petugas Lapangan):**
  - Login khusus petugas menuju halaman pemindaian QR Code (kamera perangkat / barcode scanner / input kode).
  - Validasi otomatis 3 tahap (*Tiket Valid*, *Sudah Dibayar*, *Belum Digunakan*) dan proses check-in (`Used`).
  - Rekap kehadiran peserta per konser secara real-time.

---

## 4. Penjelasan Alur Pemesanan

Alur aplikasi TIKETIN berjalan terintegrasi dari proses pemesanan oleh Customer (Langkah 1-6) hingga validasi masuk di lokasi acara oleh Ticket Officer (Langkah 7-10):

```mermaid
flowchart LR
    A["1. Cari Event"] --> B["2. Pilih Tiket"]
    B --> C["3. Isi Data & Checkout"]
    C --> D["4. Pembayaran\n(VA/QRIS/E-Wallet/Bank)"]
    D --> E["5. Verifikasi Webhook\n& Notifikasi Email"]
    E --> F["6. E-Ticket (QR Code)\nSiap Digunakan"]
    F --> G["7. Scan QR Code\n(Ticket Officer)"]
    G --> H["8. Validasi Sistem\n(Valid, Lunas, Belum Dipakai)"]
    H --> I["9. Check-In Berhasil\n(Status: Used)"]
    I --> J["10. Akses Event &\nRekap Kehadiran"]
```

### A. Alur Pemesanan Tiket Customer (Langkah 1-6)
1. **Cari Event:** Customer membuka halaman beranda (`/`) atau katalog (`/konser`), lalu mencari konser yang diinginkan berdasarkan artis, jenis pertunjukan, atau kota.
2. **Pilih Tiket:** Pada halaman detail konser (`/konser/{slug}`), Customer melihat sisa kuota real-time lalu memilih kategori tiket dan jumlah pembelian.
3. **Isi Data & Checkout:** Sistem mengarahkan Customer ke halaman konfirmasi checkout (`/checkout/review`) untuk melengkapi nama pemesan, email penerima E-Ticket, nomor HP, serta memilih metode pembayaran. Saat dikonfirmasi (`POST /checkout`), kuota tiket langsung dipotong secara atomik dan kode pesanan (`TKT-...`) dibuat.
4. **Pembayaran:** Pada halaman detail pesanan (`/pesanan/{id}`), Customer menerima nomor Virtual Account / referensi QRIS / E-Wallet / rekening Transfer Bank beserta batas waktu pembayaran.
5. **Verifikasi & Notifikasi:** Pembayaran diverifikasi secara otomatis melalui callback webhook Payment Gateway (`POST /api/payment/webhook`) atau diverifikasi manual oleh Admin setelah upload bukti transfer. Status pesanan berubah menjadi `paid` dan sistem otomatis mencatat pengiriman email notifikasi.
6. **Menerima E-Ticket (QR Code):** Sistem menerbitkan kode E-Ticket unik (`ETK-...`) beserta QR Code pada halaman `/eticket/{kode}` yang siap ditunjukkan saat memasuki venue.

### B. Alur Validasi Tiket di Lokasi oleh Ticket Officer (Langkah 7-10)
7. **Scan QR Code:** Petugas lapangan login ke portal `/officer` lalu memindai QR Code E-Ticket pengunjung menggunakan kamera, scanner USB, atau memasukkan kode tiket.
8. **Validasi Sistem:** Sistem memeriksa 3 syarat secara otomatis: *(1) Tiket Valid*, *(2) Sudah Dibayar (Lunas)*, dan *(3) Belum Digunakan*.
9. **Check-In Berhasil:** Jika ketiga syarat terpenuhi, petugas menekan konfirmasi check-in sehingga status tiket berubah dari `valid` menjadi `used` (mencegah pemakaian ganda).
10. **Akses Event & Rekap Kehadiran:** Pengunjung dipersilakan masuk melalui gate sesuai kategori tiketnya, dan data kehadiran otomatis tercatat pada halaman rekap (`/officer/rekap`).

---

## 5. Dokumentasi Tangkapan Layar (Screenshot Aplikasi)

> **Petunjuk Pengisian:** Simpan file gambar tangkapan layar Anda (format `.png` atau `.jpg`) ke dalam folder `screenshots/` di dalam direktori proyek ini dengan nama file sesuai daftar di bawah, atau sesuaikan path gambarnya.

### 5.1 Halaman Publik & Alur Pemesanan Customer

#### 1. Halaman Beranda & Pencarian Konser
<img width="1158" height="1600" alt="image" src="https://github.com/user-attachments/assets/b9e5ab83-7c25-4926-aacc-629a06f69a5a" />

*Keterangan: Tampilan beranda TIKETIN yang menampilkan hero pencarian konser, sorotan panggung utama, jadwal lengkap pertunjukan, dan ringkasan 4 peran sistem.*

#### 2. Halaman Katalog & Filter Konser
<img width="1600" height="1530" alt="image" src="https://github.com/user-attachments/assets/55d5a215-85c9-45f9-a711-ad6d16767ee6" />

*Keterangan: Halaman pencarian dan penyaringan konser berdasarkan artis, format pertunjukan, kota, dan harga.*

#### 3. Halaman Detail Konser & Pemilihan Kategori Tiket (Langkah 2)
<img width="1600" height="1060" alt="image" src="https://github.com/user-attachments/assets/3c9fd7b0-4e45-4552-a2ae-1d3664982aab" />

*Keterangan: Informasi lengkap jadwal, venue, syarat ketentuan, serta pemilihan kategori tiket dengan sisa kuota real-time.*

#### 4. Halaman Checkout & Pemilihan Metode Pembayaran (Langkah 3)
<img width="1600" height="976" alt="image" src="https://github.com/user-attachments/assets/dcd9d85b-0c5c-4085-9ff1-72b15f27005e" />

*Keterangan: Formulir pengisian data pemesan dan pemilihan metode pembayaran (Virtual Account, QRIS, E-Wallet, Transfer Bank).*

#### 5. Halaman Pembayaran, Verifikasi Webhook & Email Notifikasi (Langkah 4-5)
<img width="1600" height="961" alt="image" src="https://github.com/user-attachments/assets/ef4493d1-9ac0-4f4e-857e-d55ab9c4e6fc" />
<img width="1600" height="955" alt="image" src="https://github.com/user-attachments/assets/bf1bc77e-4961-492e-b82d-a1a3cd857781" />

*Keterangan: Tampilan tagihan, simulasi callback webhook Payment Gateway, status pembayaran terverifikasi, dan log email notifikasi.*

#### 6. Tampilan E-Ticket Digital dengan QR Code (Langkah 6)
<img width="1600" height="917" alt="image" src="https://github.com/user-attachments/assets/1ab0ff95-6c14-43c5-b665-4431d855152f" />

*Keterangan: Tiket elektronik siap cetak yang memuat detail konser, kategori tiket, gate masuk, kode unik, dan QR Code.*

---

### 5.2 Dashboard Admin Sistem

#### 7. Dashboard Utama Admin
<img width="1600" height="825" alt="image" src="https://github.com/user-attachments/assets/ddc9055d-5d4b-4454-831a-a7a9dedba89e" />

*Keterangan: Ringkasan KPI seluruh platform, grafik keterisian kuota konser, dan transaksi terbaru.*

#### 8. Laporan Penjualan & Pengaturan Sistem
<img width="3834" height="1983" alt="image" src="https://github.com/user-attachments/assets/ca81dc93-2a42-45f7-89a8-f4cf65c825e1" />

*Keterangan: Rekapitulasi penjualan per acara (dengan tombol Export CSV & Cetak) serta konfigurasi Payment Gateway dan log email.*

---

