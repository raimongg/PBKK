# Dokumentasi Sistem — FOODORDER (Aplikasi Pemesanan Makanan Online & Booking Tempat)

## 1. Deskripsi Umum Sistem
**ManganRek (FOODORDER)** adalah aplikasi web pemesanan makanan online dan reservasi tempat berbasis **Front End** dan **Back End** menggunakan **CodeIgniter 4.7**, **PHP 8.2+**, **MySQL/MariaDB**, **Bootstrap 5.3**, **JavaScript**, dan **Chart.js** yang telah di-deploy pada https://manganrek.freedev.app. Sistem melayani kebutuhan pemesanan (*Dine In* dengan Scan QR Meja, *Online Order (Ambil Sendiri)*, dan *Delivery Order*), pembayaran multi-kanal (**Payment Gateway Demo & Midtrans Snap/Core API + Webhook SHA-512** untuk QRIS, Transfer Bank VA, E-Wallet, dan Tunai), reservasi meja (**Booking Tempat ber-DP**), pengelolaan dapur/kasir, manajemen master data oleh admin, serta pelaporan transaksi dan ekspor CSV/PDF.

## 2. Analisis Kebutuhan

### 2.1 Kebutuhan Fungsional
1. **Autentikasi & Otorisasi (3 Role: Admin, Kasir, Customer)**
   - Registrasi akun Customer dengan validasi input dan hashing password `bcrypt`.
   - Login dan Logout berbasis session dengan proteksi CSRF global.
   - Pembatasan hak akses rute menggunakan `AuthFilter`, `GuestFilter`, dan `RoleFilter`.
   - Manajemen profil pengguna dan ubah password.
2. **Katalog, Pencarian & Pemesanan (Front End / Customer)**
   - Status jam buka toko real-time (`Buka / Tutup`, `09:00 - 22:00 WIB`) dan footer informasi toko lengkap.
   - Strip **Paling Sering Dipesan** serta badge `Terlaris` / `Baru` dan status stok (`Sisa N`, `Habis`).
   - **Live Search** (debounce `280ms`, `GET /api/menus`) dengan *skeleton shimmer*, filter 6 kategori (termasuk **Makanan Western**), tab *Favorit Saya*, preset & input rentang harga, serta pengurutan.
   - Quick-view modal dan detail menu dengan **varian** (level pedas / ukuran & gula-es / kematangan steak), **add-on**, kalkulasi harga dinamis, serta catatan per item.
   - Tombol `Tambah` berubah menjadi stepper `- 1 +` (`POST /cart/set-qty`), badge jumlah di navbar, toast notifikasi, dan sticky bottom cart bar di layar mobile (`< 992px`).
   - Checkout mendukung *Dine In* (modal Scan QR Meja & parameter `/?meja=`), *Online Order (Ambil Sendiri)*, *Delivery Order* (ongkir `Rp 10.000`, gratis min. `Rp 100.000`), serta validasi kode **Voucher** (`POST /voucher/check`).
   - **Payment Gateway Multi-Kanal (`/payment/*`)**: mendukung **QRIS** (kode QR scannable + NMID + countdown), **Transfer Bank Virtual Account** (BCA, BNI, BRI, Mandiri Bill, Permata, CIMB), **E-Wallet** (GoPay, ShopeePay, DANA, OVO), dan **Tunai/COD**, lengkap dengan opsi ganti metode sebelum lunas, Mode Demo interaktif bawaan (`midtrans.demoMode = true`), serta integrasi Midtrans Snap API + Core API + Webhook ber-verifikasi SHA-512.
   - Transaksi database atomik, timeline pelacakan 4 tahap + estimasi waktu, pembatalan pesanan (`menunggu` → `dibatalkan` + stok kembali), **Pesan Lagi** (`reorder`), **Favorit** (`♡`), dan **Rating & Ulasan** setelah pesanan selesai.
3. **Booking Tempat / Reservasi Meja (`/booking` & `/admin/reservations`)**
   - Customer/Guest dapat memilih area (*Indoor AC*, *Outdoor Taman*, *VIP Private Room*), tanggal, slot jam (`10:00` – `21:00 WIB`), jumlah tamu (`1–20`), nominal & metode DP (`qris`, `transfer`, `ewallet`), membayar DP lewat popup Payment Gateway, dan menulis catatan khusus (`BK-YYYYMMDD-XXXX`).
   - Kasir/Admin dapat memfilter reservasi, menetapkan nomor meja, memverifikasi DP, dan mengubah status (`menunggu`, `dikonfirmasi`, `selesai`, `dibatalkan`).
4. **Operasional Kasir & Master Data Admin (Backoffice)**
   - Dashboard KPI, grafik pendapatan 7 hari (Chart.js adaptif Light/Dark mode), ringkasan status, dan daftar stok menipis.
   - Kelola antrean pesanan, update status pesanan & pembayaran, cetak struk/nota, serta laporan transaksi + Export CSV & Cetak PDF.
   - **Khusus Admin:** CRUD Kategori Menu, CRUD Daftar Menu + Upload Foto, dan CRUD Pengguna & Role.

### 2.2 Kebutuhan Non-Fungsional
- **Visual & Tema:** Sistem desain *Forest + Off-White + Emerald Accent* (Dual Light & Dark Mode), tipografi *Space Grotesk + DM Sans + JetBrains Mono*, *Tabler Icons*, fotografi studio makanan nyata, dan **corak Batik Jawa (Kawung & Tumpal)** pada sisi kiri dan kanan layout storefront.
- **Keamanan & Integritas:** Password `bcrypt`, proteksi CSRF global (dengan pengecualian terkontrol pada webhook Midtrans yang divalidasi tanda tangan `SHA-512`), escaping HTML (`esc()`), RBAC middleware filter, serta Foreign Key & database transaction pada **10 tabel MySQL berelasi** (terverifikasi **15 PHPUnit test / 185 assertion lulus**).

## 3. Arsitektur Database (10 Tabel Berelasi)
| No | Nama Tabel | Fungsi | Relasi Utama |
|---|---|---|---|
| 1 | `users` | Akun Admin, Kasir, Customer | 1:N ke `carts`, `orders`, `favorites`, `reviews`, `reservations` |
| 2 | `categories` | Master 6 kategori menu (termasuk `Makanan Western`) | 1:N ke `menus` |
| 3 | `menus` | Data menu, harga, stok, gambar, `is_baru`, `varian_json` | N:1 ke `categories`, 1:N ke `carts`, `order_items`, `favorites`, `reviews` |
| 4 | `carts` | Keranjang belanja persisten + varian, add-on, harga tambahan | N:1 ke `users`, N:1 ke `menus` |
| 5 | `orders` | Header pesanan + `ongkir`, `voucher_code`, `diskon`, `estimasi_menit`, kolom payment gateway (`midtrans_order_id`, `snap_token`, `payment_url`, `payment_type`, `payment_status_detail`, `paid_at`) | N:1 ke `users` (`user_id` & `handled_by`), 1:N ke `order_items` |
| 6 | `order_items` | Snapshot menu, harga satuan, `varian`, `addons`, `qty`, `subtotal` | N:1 ke `orders`, N:1 ke `menus` |
| 7 | `vouchers` | Kode promo & syarat diskon | Direferensikan pada proses checkout |
| 8 | `favorites` | Menu favorit customer | N:1 ke `users`, N:1 ke `menus` (Unique `user_id, menu_id`) |
| 9 | `reviews` | Rating (1–5) & ulasan terverifikasi | N:1 ke `users`, `menus`, `orders` |
| 10 | `reservations` | Reservasi meja (`kode_booking`, area, tanggal, jam, tamu, `nomor_meja`, DP & kolom payment gateway) | N:1 ke `users` (`user_id` & `handled_by`) |

## 4. Dokumen & Diagram Terkait
- **Product Requirements Document (PRD)**: `./PRD_FOODORDER.md` & `./PRD_FOODORDER.pdf`
- **Entity Relationship Diagram (ERD)**: `../02_DATABASE/ERD.png`
- **Use Case Diagram**: `./UseCase.png`
- **Activity Diagram**: `./ActivityDiagram.png`
- **Screenshot Aplikasi**: `./Screenshot/`
