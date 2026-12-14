# ManganRek (FOODORDER) — Aplikasi Pemesanan Makanan Online (CodeIgniter 4)

Source code aplikasi web **ManganRek (FOODORDER)** menggunakan **CodeIgniter 4**, **PHP 8**, **MySQL**, **Bootstrap 5**, **JavaScript**, dan **Chart.js**.

## Instalasi Cepat
1. Impor file `../../02_DATABASE/database.sql` ke MySQL (membuat database `foodorder_db`).
2. Pastikan konfigurasi koneksi MySQL di file `.env` sesuai dengan server lokal Anda.
3. Jalankan `composer install` (jika `vendor/` belum tersedia).
4. Pastikan ekstensi PHP `intl` aktif di `php.ini`, lalu jalankan:
   ```bash
   php spark serve
   ```
5. Buka `http://localhost:8080`.

## Akun Demo
- **Admin**: `admin@foodorder.id` / `admin123`
- **Kasir**: `kasir@foodorder.id` / `kasir123`
- **Customer**: `budi@foodorder.id` / `customer123`

## Pengujian
```bash
vendor/bin/phpunit tests/feature/ManganRek (FOODORDER)Test.php
```
