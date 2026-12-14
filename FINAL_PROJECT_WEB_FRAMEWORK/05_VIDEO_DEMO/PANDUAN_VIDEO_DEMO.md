# Panduan & Skenario Video Demo Aplikasi — FOODORDER

Dokumen ini berisi skenario terstruktur berdurasi **7–8 menit** (sesuai ketentuan **5–10 menit**) untuk merekam video demo `Video_Demo.mp4` dan panduan saat **Presentasi & Demo Langsung**.

## Persiapan Sebelum Merekam
1. Pastikan MySQL (XAMPP / Laragon / MySQL Server) berjalan dan database `foodorder_db` telah diimpor dari `02_DATABASE/database.sql`.
2. Jalankan aplikasi CodeIgniter 4 melalui terminal:
   ```bash
   cd 01_SOURCE_CODE/foodorder
   php spark serve
   ```
3. Buka browser di `http://localhost:8080` pada resolusi 1920x1080 (atau 1280x720) dan gunakan OBS Studio / Windows Game Bar untuk merekam layar + mikrofon.
4. Siapkan akun demo:
   - **Admin**: `admin@foodorder.id` / `admin123`
   - **Kasir**: `kasir@foodorder.id` / `kasir123`
   - **Customer**: `budi@foodorder.id` / `customer123`

---

## Alur Skenario Rekaman (Target: 7 Menit 30 Detik)

### 1. Pembukaan & Pengenalan Aplikasi (00:00 – 00:45)
- Perkenalkan nama/anggota kelompok, mata kuliah Web Framework, serta tema **ManganRek (FOODORDER) — Aplikasi Pemesanan Makanan Online**.
- Jelaskan stack teknis: **CodeIgniter 4, PHP 8, MySQL (6 tabel berelasi), Bootstrap 5, JavaScript, Chart.js**.
- Tunjukkan halaman utama (Beranda & Katalog Menu) serta tunjukkan tampilan **responsif** (perkecil jendela browser / buka DevTools Mobile View).

### 2. Autentikasi & Validasi Form (00:45 – 01:45)
- Buka halaman **Daftar (Register)**, coba submit form kosong atau email tidak valid untuk menunjukkan **validasi server-side** dan pesan error.
- Daftarkan 1 akun customer baru atau login menggunakan akun Customer (`budi@foodorder.id`).
- Tunjukkan bahwa customer tidak dapat mengakses URL `/admin/dashboard` (otomatis ditolak oleh **Role Filter Authorization**).

### 3. Alur Pemesanan Customer (01:45 – 03:30)
- Cari menu menggunakan kolom **Pencarian** dan **Filter Kategori** (misalnya: *Makanan Utama*, *Minuman*).
- Klik detail menu dan tambahkan 2–3 menu ke **Keranjang Belanja**.
- Buka halaman **Keranjang**: ubah jumlah (`qty`), tambahkan catatan (misal: *"Pedas sedang"*), dan hapus 1 item untuk menunjukkan fitur keranjang terhubung ke database (`carts`).
- Lanjutkan ke **Checkout**: pilih tipe pesanan (*Dine In / Online Order (Ambil Sendiri) / Delivery Order*), isi nomor meja atau alamat, pilih metode pembayaran (*QRIS / Transfer / Tunai / E-Wallet*), lalu klik **Buat Pesanan**.
- Tunjukkan halaman **Riwayat & Detail Pesanan** (status awal: `Menunggu`, stok menu otomatis berkurang).

### 4. Pengelolaan Pesanan oleh Role Kasir (03:30 – 04:45)
- Logout dari Customer, lalu login sebagai **Kasir** (`kasir@foodorder.id`).
- Tunjukkan **Dashboard Kasir** dan menu navigasi (Kasir dapat mengelola pesanan & melihat laporan, namun tidak memiliki akses ke CRUD Master User/Kategori).
- Buka menu **Kelola Pesanan**, cari pesanan yang baru dibuat Customer.
- Ubah status pembayaran menjadi **Lunas** dan status pesanan secara bertahap: `Menunggu` → `Diproses` → `Siap` → `Selesai`.
- Klik tombol **Cetak Struk** untuk menampilkan struk transaksi siap cetak.

### 5. CRUD Master Data & Laporan oleh Role Admin (04:45 – 06:45)
- Logout dari Kasir, lalu login sebagai **Admin** (`admin@foodorder.id`).
- Tunjukkan **Dashboard Admin**: kartu statistik KPI (Total Omzet, Total Pesanan, Pesanan Aktif, Total Menu), **Grafik Penjualan 7 Hari Terakhir (Chart.js)**, dan peringatan stok menipis.
- **CRUD Kategori**: Tambah kategori baru, edit nama/deskripsi, lalu hapus kategori uji coba.
- **CRUD Menu**: Tambah menu baru lengkap dengan **upload gambar**, validasi harga/stok, edit menu, dan tampilkan perubahan langsung di halaman katalog.
- **CRUD Pengguna**: Tunjukkan daftar pengguna multi-role (Admin, Kasir, Customer) dan fitur tambah/edit/aktivasi user.
- **Laporan Transaksi**: Filter berdasarkan rentang tanggal dan status, tunjukkan ringkasan pendapatan & menu terlaris, lalu klik **Export CSV** dan **Cetak Laporan**.

### 6. Penutup (06:45 – 07:30)
- Tunjukkan sekilas struktur database `foodorder_db` (6 tabel berelasi) di phpMyAdmin/SQL dan repositori GitHub.
- Tutup presentasi dengan merangkum kesesuaian fitur terhadap seluruh ketentuan Final Project.

---

## Catatan Pengumpulan
Setelah selesai merekam, simpan file video hasil rekaman ke folder ini dengan nama tepat:
`05_VIDEO_DEMO/Video_Demo.mp4`
