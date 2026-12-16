# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## ManganRek (FOODORDER) - Aplikasi Pemesanan Makanan & Booking Tempat Restoran

| Atribut Dokumen | Keterangan |
|---|---|
| **Nama Produk** | ManganRek (FOODORDER) |
| **Konsep Restoran** | Restoran hidangan & minuman lintas negara dengan identitas lokal hangat khas Jawa Timur (*Satu restoran, banyak cita rasa dunia*) |
| **Versi Dokumen** | 2.2 (Sinkron dengan Rebrand ManganRek, Booking Tempat DP & Payment Gateway Multi-Kanal) |
| **Platform & Stack** | Web Responsif (Desktop & Mobile) - CodeIgniter 4.7, PHP 8.2+, MySQL/MariaDB, Bootstrap 5.3, Chart.js |
| **Live Demo** | https://manganrek.freedev.app |
| **Target Pengguna** | Customer (Pelanggan), Kasir / Staff Operasional, Administrator Restoran |
| **Status** | Terimplementasi, Ter-deploy & Terverifikasi (15 PHPUnit Tests / 185 Assertions) |

---

## 1. Latar Belakang & Tujuan Produk

### 1.1 Pernyataan Masalah
Operasional restoran konvensional menghadapi empat masalah utama:
1. Antrean pemesanan di kasir saat jam sibuk dan kesalahan pencatatan permintaan khusus pelanggan (level pedas, less ice, alergi bahan).
2. Ketidaksinkronan stok menu antara dapur dan kasir yang menyebabkan pesanan ditolak setelah pembayaran.
3. Tidak adanya kanal reservasi meja terpusat (Indoor, Outdoor, VIP) dan pelacakan status pesanan mandiri bagi pelanggan.
4. Proses rekap laporan penjualan harian/bulanan yang masih manual.

### 1.2 Konsep Bisnis & Nilai Jual ManganRek
**ManganRek (FOODORDER)** adalah restoran dengan konsep hidangan dan minuman dari berbagai negara (Nusantara hingga Western & minuman kafe) yang dilengkapi aplikasi pemesanan sendiri. Pelanggan dapat memesan lewat tiga cara: **Delivery Order** (diantar ke rumah), **Online Order** (pesan dulu, ambil sendiri), atau **Dine In** (makan di tempat), serta melakukan **Booking Tempat dengan DP yang disepakati**.

Empat nilai jual utama produk:
1. **Satu restoran, banyak cita rasa dunia:** Pelanggan tidak perlu pindah tempat untuk mencicipi masakan dari berbagai negara.
2. **Tiga cara pesan dalam satu aplikasi:** Fleksibel sesuai kebutuhan, mau santai di rumah (*Delivery Order*), pesan dulu ambil sendiri (*Online Order*), atau makan di tempat (*Dine In*).
3. **Identitas lokal, menu global:** Nama *ManganRek*, gaya bahasa hangat khas Jawa Timur, serta ornamen corak Batik Jawa (*Kawung & Tumpal*) memberi karakter lokal yang akrab.
4. **Pengalaman lebih cepat:** Pesan, booking meja ber-DP, dan bayar langsung lewat aplikasi mengurangi waktu tunggu dan antrean.

### 1.3 Tujuan Teknis Produk
- Menyediakan aplikasi web pemesanan makanan *Front End* dan *Back End* berbasis **CodeIgniter 4** dengan **10 tabel MySQL saling berelasi**.
- Mendukung 3 skenario layanan (**Delivery Order**, **Online Order**, **Dine In** dengan Scan QR Meja) serta layanan **Booking Tempat dengan DP yang disepakati** (`dp_nominal`, `metode_dp`, `status_dp`).
- Menyediakan kendali operasional real-time bagi **Kasir/Staff** dan pengelolaan master data penuh bagi **Admin** dengan pembatasan akses berbasis peran (*RBAC*).

---

## 2. Persona Pengguna & Matriks Hak Akses (RBAC)

| Peran | Deskripsi | Hak Akses Utama |
|---|---|---|
| **Guest (Publik)** | Pengunjung yang belum login | Melihat katalog menu, live search, filter kategori & harga, detail menu & ulasan, membuat booking tempat, registrasi & login. |
| **Customer** | Pelanggan terdaftar (`role = customer`) | Seluruh akses Guest + favorit (`♡`), keranjang & stepper `- 1 +`, checkout (varian, add-on, voucher, ongkir), lacak status + estimasi waktu, batalkan pesanan (`menunggu`), pesan lagi (`reorder`), riwayat & batalkan booking, kirim rating & ulasan. |
| **Kasir / Staff** | Petugas operasional restoran (`role = kasir`) | Dashboard KPI & grafik 7 hari, kelola antrean pesanan, ubah status pesanan & pembayaran, cetak struk/nota, kelola booking tempat & tetapkan nomor meja, laporan transaksi & ekspor CSV/PDF. **Dilarang** mengakses CRUD Kategori, Menu, dan User. |
| **Admin** | Pengelola sistem penuh (`role = admin`) | Seluruh akses Kasir + **CRUD Kategori Menu**, **CRUD Daftar Menu & Upload Foto**, serta **CRUD Pengguna & Role**. |

---

## 3. Lingkup Fitur & Kebutuhan Fungsional

### 3.1 Storefront & Katalog Menu (Publik & Customer)
| ID | Fitur | Deskripsi & Kriteria Penerimaan (*Acceptance Criteria*) |
|---|---|---|
| **FR-01** | **Status Jam Buka Toko** | Menampilkan indikator status toko (`Buka` / `Tutup`, jam `09:00 - 22:00 WIB`) secara real-time di navbar dan footer. |
| **FR-02** | **Paling Sering Dipesan** | Menampilkan strip horizontal *scroll-snap* berisi 4 menu terlaris berdasarkan jumlah terjual (`order_items`) dan rating tertinggi. |
| **FR-03** | **Live Search & Skeleton Loading** | Pencarian kata kunci pada `/api/menus` berjalan otomatis saat mengetik (debounce `280ms`) dengan tampilan *skeleton shimmer* saat memuat dan *empty state* + tombol reset jika tidak ditemukan. |
| **FR-04** | **Filter Kategori, Harga & Urutan** | Mendukung filter 6 kategori (*Makanan Utama*, *Makanan Western*, *Minuman*, *Camilan*, *Dessert*, *Paket Hemat*), tab *Favorit Saya*, preset rentang harga (`< Rp 20rb`, `Rp 20rb - 50rb`, `> Rp 50rb`), input min–maks harga, serta pengurutan (Terbaru, Termurah, Termahal, A–Z). |
| **FR-05** | **Status Stok & Kartu Habis** | Menu dengan `stok <= 10` menampilkan badge `Sisa N`; menu dengan `stok = 0` meredupkan foto (grayscale) dan menonaktifkan tombol pesan (`Stok Habis`). |
| **FR-06** | **Quick-View Modal & Detail Menu** | Menampilkan deskripsi lengkap tanpa terpotong, rating rata-rata, pilihan **varian** (misal: level pedas, ukuran/gula-es, tingkat kematangan steak), pilihan **add-on** (misal: extra telur, potato wedges, extra keju), kalkulasi harga dinamis, serta catatan per item. |
| **FR-07** | **Badge Terlaris / Baru & Favorit** | Badge `Terlaris` dan `Baru` ditempatkan rapi di bawah foto menu; tombol hati (`♡`) menyimpan/menghapus menu favorit ke tabel `favorites` via `POST /favorites/toggle`. |

### 3.2 Keranjang, Checkout & Pelacakan Pesanan (Customer)
| ID | Fitur | Deskripsi & Kriteria Penerimaan |
|---|---|---|
| **FR-08** | **Badge Keranjang, Toast & Stepper** | Tombol Keranjang navbar menampilkan jumlah total item; klik `Tambah` memunculkan toast notifikasi dan mengubah tombol menjadi stepper `- 1 +` (`POST /cart/set-qty`) tanpa reload halaman. |
| **FR-09** | **Sticky Bottom Bar Mobile** | Pada layar mobile (`< 992px`), muncul bar keranjang menempel di bawah layar menampilkan total item dan nominal belanja. |
| **FR-10** | **Checkout Multi-Tipe & QR Meja** | Mendukung **Dine In** (wajib nomor meja, mendukung QR `/?meja=...` dan modal Scan QR Meja), **Online Order** (pesan dulu, ambil sendiri di kasir), dan **Delivery Order** (diantar ke rumah, wajib alamat pengiriman + ongkir flat `Rp 10.000`, gratis jika subtotal `>= Rp 100.000`). |
| **FR-11** | **Promo & Voucher Diskon** | Pelanggan dapat menyalin kode voucher (`HEMAT15`, `GRATISONGKIR`, `MAKANBARENG`) dan memvalidasi potongan via `POST /voucher/check` sebelum membuat pesanan. |
| **FR-12** | **Transaksi Atomik & Stok** | Checkout berjalan dalam *database transaction*: membuat `orders` & `order_items` (dengan snapshot harga), mengurangi `menus.stok`, dan mengosongkan `carts`. |
| **FR-13** | **Timeline Tracking & Estimasi** | Halaman detail pesanan menampilkan progress 4 tahap (`Diterima` → `Diproses` → `Siap` → `Selesai / Diantar`) beserta estimasi waktu (menit). |
| **FR-14** | **Pembatalan & Pesan Lagi** | Pesanan berstatus `menunggu` dapat dibatalkan customer (`POST /orders/{id}/cancel`) dan otomatis mengembalikan stok. Tombol `Pesan Lagi` (`POST /orders/{id}/reorder`) menyalin item transaksi lama ke keranjang dalam 1 klik. |
| **FR-15** | **Rating & Ulasan** | Customer dapat memberi rating bintang (1–5) dan komentar pada menu setelah pesanan berstatus `selesai` (`POST /reviews/store`). |

### 3.3 Booking Tempat / Reservasi Meja
| ID | Fitur | Deskripsi & Kriteria Penerimaan |
|---|---|---|
| **FR-16** | **Formulir Booking Tempat + DP** | Tersedia di `/booking` untuk memilih area (*Indoor AC* min DP `Rp 50.000`, *Outdoor Taman* min DP `Rp 50.000`, *VIP Private Room* min DP `Rp 150.000`), tanggal (`>= hari ini`), slot jam (`10:00 - 21:00 WIB`), jumlah tamu (`1-20`), nominal DP yang disepakati (`dp_nominal`), metode bayar DP (`qris`/`transfer`/`ewallet`), kontak, dan catatan; menghasilkan kode `BK-YYYYMMDD-XXXX`. |
| **FR-17** | **Kelola Meja & Verifikasi DP** | Admin/Kasir mengelola antrean booking di `/admin/reservations`, memfilter berdasarkan tanggal/area/status, menetapkan `nomor_meja`, memverifikasi status DP (`belum_bayar` / `lunas`), dan mengubah status (`menunggu`, `dikonfirmasi`, `selesai`, `dibatalkan`). |

### 3.4 Backoffice Kasir & Admin
| ID | Fitur | Deskripsi & Kriteria Penerimaan |
|---|---|---|
| **FR-18** | **Dashboard KPI & Chart.js** | Menampilkan total omzet lunas, omzet hari ini, pesanan aktif, jumlah menu & pelanggan, grafik pendapatan 7 hari terakhir (adaptif Light/Dark mode), serta daftar stok menipis (`<= 10`). |
| **FR-19** | **Manajemen Pesanan & Struk** | Kasir/Admin dapat memfilter pesanan, melihat varian/add-on/catatan tiap item, mengubah status pesanan & pembayaran (`belum_bayar` / `lunas`), dan mencetak struk di `/admin/orders/{id}/receipt`. |
| **FR-20** | **Laporan Transaksi & Ekspor** | Filter laporan berdasarkan rentang tanggal, status, dan metode bayar; menampilkan ringkasan omzet, menu terlaris, cetak PDF, dan unduh CSV UTF-8 BOM (`/admin/reports/export`). |
| **FR-21** | **CRUD Master Data (Admin)** | Admin mengelola CRUD penuh pada **Kategori** (`/admin/categories`), **Menu + Upload Foto** (`/admin/menus`), dan **Pengguna & Role** (`/admin/users`). |
| **FR-22** | **Payment Gateway Multi-Kanal** | Menyediakan pembayaran interaktif (Mode Demo bawaan & integrasi Midtrans Snap/Core API + Webhook SHA-512) untuk **QRIS** (kode QR scannable), **Transfer Bank VA** (BCA, BNI, BRI, Mandiri Bill, Permata, CIMB), **E-Wallet** (GoPay, ShopeePay, DANA, OVO), dan **Tunai/COD** pada Checkout Pesanan maupun DP Booking Tempat, termasuk ganti metode sebelum lunas. |

---

## 4. Arsitektur Data (10 Tabel Berelasi)

| No | Tabel | Fungsi | Relasi Foreign Key |
|---|---|---|---|
| 1 | `users` | Akun Admin, Kasir, Customer | Direferensikan oleh `carts`, `orders`, `favorites`, `reviews`, `reservations` |
| 2 | `categories` | Master kategori menu (termasuk `Makanan Western`) | Direferensikan oleh `menus` (`category_id`) |
| 3 | `menus` | Daftar menu, harga, stok, gambar, `is_baru`, `varian_json` | `category_id` → `categories.id` |
| 4 | `carts` | Keranjang belanja persisten + `varian`, `addons`, `harga_tambahan` | `user_id` → `users.id`, `menu_id` → `menus.id` |
| 5 | `orders` | Header pesanan + `ongkir`, `voucher_code`, `diskon`, `estimasi_menit`, kolom payment gateway (`midtrans_order_id`, `snap_token`, `payment_url`, `payment_type`, `payment_status_detail`, `paid_at`) | `user_id` → `users.id`, `handled_by` → `users.id` |
| 6 | `order_items` | Snapshot menu, harga satuan, `varian`, `addons`, `qty`, `subtotal` | `order_id` → `orders.id`, `menu_id` → `menus.id` |
| 7 | `vouchers` | Kode promo diskon nominal/persentase & syarat minimal belanja | Independen (direferensikan `orders.voucher_code`) |
| 8 | `favorites` | Daftar menu favorit per customer (Unique `user_id, menu_id`) | `user_id` → `users.id`, `menu_id` → `menus.id` |
| 9 | `reviews` | Rating (1–5) & ulasan terverifikasi dari pesanan selesai | `user_id` → `users.id`, `menu_id` → `menus.id`, `order_id` → `orders.id` |
| 10 | `reservations` | Reservasi meja (`kode_booking`, area, tanggal, jam, tamu, `nomor_meja`, DP & kolom payment gateway) | `user_id` → `users.id`, `handled_by` → `users.id` |

---

## 5. Persyaratan Non-Fungsional & UI/UX

- **Sistem Desain:** Tema *Forest + Off-White + Singular Emerald Accent* (`#1B6B48` terang / `#1F7D54` gelap) dengan **Dual Light & Dark Mode**, tipografi **Space Grotesk** + **DM Sans** + **JetBrains Mono**, **Tabler Icons**, fotografi studio makanan asli tanpa overlay pill di atas gambar, serta **corak Batik Jawa (Kawung & Tumpal)** di sisi kiri dan kanan layout storefront.
- **Responsivitas & Aksesibilitas:** Mendukung viewport desktop (`>= 1200px`), tablet, dan mobile (`< 768px`) dengan *sticky bottom cart bar*, fokus ring `:focus-visible`, ukuran target sentuh minimal `44px`, dan kepatuhan penuh pada `@media (prefers-reduced-motion: reduce)`.
- **Keamanan:** Password hashing `PASSWORD_BCRYPT`, proteksi CSRF pada seluruh endpoint POST/AJAX (dengan pengecualian terkontrol pada webhook Midtrans ber-verifikasi `SHA-512`), escaping HTML (`esc()`), validasi server-side, dan RBAC middleware filter.
- **Pengujian:** Terverifikasi otomatis melalui PHPUnit (`tests/feature/FoodOrderTest.php` & `tests/feature/PaymentGatewayTest.php`) dengan hasil **15 test, 185 assertion lulus (0 warning)**.
