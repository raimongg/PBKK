# Week 09 — Pengenalan Framework CodeIgniter 4 (PBKK)

Repositori/folder pengumpulan Tugas Pertemuan 9 mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)** menggunakan **CodeIgniter 4.7.6**.

Laporan lengkap beserta cuplikan kode, ERD, dan hasil verifikasi dapat dibaca di [laporan.md](laporan.md).

---

## Struktur Folder

```text
Week-09/
├── .gitignore
├── README.md
├── laporan.md                    # Laporan praktikum lengkap
├── latihan1-portal-artikel/      # Latihan 1: Portal Artikel & Berita Kampus (Port 8081)
├── latihan2-elibrary/            # Latihan 2A: Sistem Perpustakaan Digital / E-Library (Port 8082)
├── latihan2-coffeeshop/          # Latihan 2B: Katalog & Pemesanan Coffee Shop (Port 8083)
├── run-latihan1.ps1              # Script launcher Latihan 1
├── run-latihan2-elibrary.ps1     # Script launcher Latihan 2A
└── run-latihan2-coffeeshop.ps1   # Script launcher Latihan 2B
```

---

## Pemetaan Topik Latihan 1 & Latihan 2

| No | Topik Latihan 1 | Penerapan |
| :-: | --- | --- |
| 1 | **Instalasi & Konfigurasi CI4** | CodeIgniter `4.7.6` via Composer, `.env.example` (SQLite3 & MySQLi), Migration & Seeder lengkap di ketiga proyek. |
| 2 | **Router & Controller** | `app/Config/Routes.php` dengan route group, namespace `App\Controllers\Admin`, parameter `(:num)`, dan filter per group. |
| 3 | **View Bootstrap 4** | Halaman publik (beranda, katalog/etalase, detail, keranjang, login, register) memakai Bootstrap 4.6 dengan layout & partial. |
| 4 | **SB Admin 2** | Panel menggunakan `layouts/admin.php` (SB Admin 2) dengan sidebar dinamis per role, topbar, KPI card, dan tabel. |
| 5 | **Model & CRUD** | Model CI4 dengan validasi, Query Builder, `JOIN`, paginasi Bootstrap 4, dan CRUD lengkap seluruh master data. |
| 6 | **File Upload** | Upload thumbnail artikel, avatar/foto anggota, cover buku, dan foto menu dengan validasi `is_image`, `max_size`, dan `mime_in`. |
| 7 | **Hak Akses User** | Login & Register (`password_hash` / `password_verify`), session, CSRF global, dan `AuthFilter` berparameter role (`auth:admin`, `auth:user`, `auth:member`, `auth:customer`). |

---

## Cara Instalasi & Menjalankan (Setelah Clone dari GitHub)

Karena folder `vendor/` dan `.env` dikecualikan dari Git sesuai praktik terbaik CodeIgniter 4, lakukan langkah berikut pada masing-masing folder proyek yang ingin dijalankan:

### 1. Install Dependency & Siapkan `.env`
```powershell
cd latihan1-portal-artikel
composer install
copy .env.example .env
```
*(Ulangi pola yang sama untuk `latihan2-elibrary` dan `latihan2-coffeeshop`.)*

### 2. Jalankan Migrasi & Seeder
```powershell
php spark migrate
php spark db:seed DatabaseSeeder
```
> **Catatan Windows:** Jika ekstensi `intl` / `gd` belum diaktifkan di `php.ini`, tambahkan `-d extension=intl -d extension=gd` setelah `php`.

### 3. Jalankan Server Lokal
```powershell
# Opsi A (jika extension=intl sudah aktif di php.ini)
php spark serve --port 8081

# Opsi B (langsung lewat script launcher dari folder Week-09)
powershell -ExecutionPolicy Bypass -File .\run-latihan1.ps1
powershell -ExecutionPolicy Bypass -File .\run-latihan2-elibrary.ps1
powershell -ExecutionPolicy Bypass -File .\run-latihan2-coffeeshop.ps1
```

---

## Akun Demo (Hasil Seeder)

| Proyek | URL | Role | Email | Password |
| --- | --- | --- | --- | --- |
| **Latihan 1 — Portal Artikel** | `http://localhost:8081` | Admin | `admin@portal.test` | `admin123` |
| **Latihan 1 — Portal Artikel** | `http://localhost:8081` | User | `user@portal.test` | `user123` |
| **Latihan 2A — E-Library** | `http://localhost:8082` | Admin | `admin@elibrary.test` | `admin123` |
| **Latihan 2A — E-Library** | `http://localhost:8082` | Member | `anggota@elibrary.test` | `anggota123` |
| **Latihan 2B — Coffee Shop** | `http://localhost:8083` | Admin | `admin@kopinusantara.test` | `admin123` |
| **Latihan 2B — Coffee Shop** | `http://localhost:8083` | Customer | `pelanggan@kopinusantara.test` | `pelanggan123` |
