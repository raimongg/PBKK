# LAPORAN FINAL PROJECT WEB FRAMEWORK
## ManganRek (FOODORDER) - Aplikasi Pemesanan Makanan Online & Booking Tempat Berbasis CodeIgniter 4

- **Tema Aplikasi**: ManganRek (FOODORDER) - Aplikasi Pemesanan Makanan Online & Reservasi Meja
- **Mata Kuliah**: Pemrograman Berbasis Kerangka Kerja (PBKK)
- **Disusun Oleh**:
  - Raihan Rasyid Ramadhan (`5025241224`)
  - Muhammad Daffa Ramadhan (`5025241216`)
  - Bima Novrifa Ananditya (`5025241194`)
- **Kelas**: D
- **Tahun**: 2026
- **Live Demo**: https://manganrek.freedev.app
- **Video Demo**: https://www.youtube.com/watch?v=VfvaZ74Rn-A


---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang
Perkembangan teknologi informasi di sektor kuliner mendorong pelaku usaha restoran dan kafe untuk mendigitalisasi layanan pemesanan makanan maupun reservasi meja. Proses pemesanan konvensional secara manual melalui pencatatan kertas rentan menimbulkan antrean panjang, kesalahan pencatatan varian/catatan menu, keterlambatan sinkronisasi stok, bentrok reservasi meja, serta kesulitan dalam merekap laporan penjualan harian maupun bulanan.

Untuk mengatasi permasalahan tersebut, dikembangkan aplikasi web **ManganRek (FOODORDER)** berbasis *Front End* dan *Back End* menggunakan framework **CodeIgniter 4**, basis data relasional **MySQL/MariaDB**, serta antarmuka responsif **Bootstrap 5.3**. Sistem ini memfasilitasi pemesanan makanan & reservasi meja secara mandiri oleh pelanggan (*Customer*), pengelolaan antrean pesanan, konfirmasi meja booking, dan cetak struk oleh *Kasir/Staff*, serta manajemen master data dan pelaporan transaksi oleh *Admin*.

### 1.2 Rumusan Masalah
1. Bagaimana merancang dan membangun aplikasi web pemesanan makanan dan booking tempat yang memiliki pemisahan antarmuka *Front End* dan *Back End* berbasis pola MVC di CodeIgniter 4?
2. Bagaimana menerapkan autentikasi, otorisasi multi-role (*Admin*, *Kasir*, *Customer*), validasi input, dan keamanan formulir secara konsisten?
3. Bagaimana mengelola transaksi pemesanan (varian, add-on, voucher, ongkir), reservasi meja, mutasi stok menu otomatis, dan laporan transaksi secara terintegrasi dalam basis data relasional MySQL dengan minimal 5 tabel?

### 1.3 Tujuan
1. Menghasilkan aplikasi web **ManganRek (FOODORDER)** yang responsif (desktop & mobile) dengan fitur CRUD menu & kategori (termasuk Makanan Nusantara & Makanan Western), keranjang belanja & stepper, checkout, pelacakan status pesanan, booking tempat, dan laporan transaksi.
2. Menerapkan mekanisme *Authentication*, *Role-Based Access Control (RBAC)*, proteksi CSRF, dan validasi server-side.
3. Menyediakan dokumen PRD (`PRD_FOODORDER.md/.pdf`), dokumentasi sistem (ERD 10 tabel, Use Case, Activity Diagram, screenshot), file database `.sql`, serta pengujian sistem terverifikasi.

---

## BAB II — ANALISIS KEBUTUHAN DAN LANDASAN TEORI

### 2.1 Analisis Kebutuhan Fungsional
- **Customer & Guest**: Live search (debounce + skeleton), filter kategori (termasuk *Makanan Western*) & rentang harga, melihat menu *Paling Sering Dipesan*, menyimpan favorit (`♡`), memilih varian & add-on, mengelola keranjang via stepper `- 1 +`, checkout (*Dine In* + Scan QR Meja / *Online Order (Ambil Sendiri)* / *Delivery Order* + ongkir + voucher), melacak timeline pesanan + estimasi waktu, membatalkan pesanan (`menunggu`), *Pesan Lagi* (`reorder`), memberi rating & ulasan, serta melakukan **Booking Tempat** (*Indoor AC*, *Outdoor Taman*, *VIP Private Room*).
- **Kasir / Staff**: Login backoffice, melihat dashboard KPI & grafik pendapatan 7 hari, memproses pesanan masuk, memperbarui status pesanan & pembayaran, mencetak struk/nota, mengonfirmasi booking tempat & menetapkan nomor meja, serta mengakses laporan transaksi (filter, cetak, ekspor CSV).
- **Admin**: Seluruh kemampuan Kasir ditambah manajemen master data penuh: **CRUD Kategori Menu**, **CRUD Daftar Menu + Upload Foto**, dan **CRUD Pengguna & Role**.

### 2.2 Analisis Kebutuhan Non-Fungsional
- **Visual & Responsivitas**: Desain *Forest + Off-White + Emerald Accent* dengan *Dual Light/Dark Mode*, corak **Batik Jawa (Kawung & Tumpal)** di sisi kiri/kanan desktop, fotografi studio makanan asli, serta *sticky bottom cart bar* untuk pengguna mobile.
- **Keamanan & Integritas Data**: Hashing password `bcrypt`, proteksi CSRF global, validasi input sisi server, escaping HTML (`esc()`), serta 10 tabel relasional MySQL dengan Foreign Key dan *Database Transaction*.

---

## BAB III — PERANCANGAN SISTEM

### 3.1 Use Case Diagram & Product Requirements Document (PRD)
Spesifikasi lengkap kebutuhan produk terdokumentasi di `03_DOKUMENTASI/PRD_FOODORDER.md` (`PRD_FOODORDER.pdf`), dan interaksi 3 aktor utama (*Customer*, *Kasir/Staff*, *Admin*) divisualisasikan pada `03_DOKUMENTASI/UseCase.png`.

### 3.2 Activity Diagram
Alur kerja end-to-end pemesanan makanan lintas swimlane tersimpan di `03_DOKUMENTASI/ActivityDiagram.png`.

### 3.3 Entity Relationship Diagram (ERD — 10 Tabel Berelasi)
Basis data `foodorder_db` menggunakan **10 tabel saling berelasi** (`users`, `categories`, `menus`, `carts`, `orders`, `order_items`, `vouchers`, `favorites`, `reviews`, `reservations`) yang divisualisasikan pada `02_DATABASE/ERD.png`.

---

## BAB IV — IMPLEMENTASI SISTEM

### 4.1 Implementasi Backend & Keamanan (CodeIgniter 4)
- **Filter Middleware**: `AuthFilter`, `GuestFilter`, dan `RoleFilter` (`role:admin`, `role:admin,kasir`, `role:customer`) + filter global `csrf` (dengan pengecualian terkontrol pada webhook Midtrans ber-verifikasi SHA-512), `invalidchars`, dan `secureheaders`.
- **Model (10 Model)**: `UserModel`, `CategoryModel`, `MenuModel`, `CartModel`, `OrderModel`, `OrderItemModel`, `VoucherModel`, `FavoriteModel`, `ReviewModel`, dan `ReservationModel`.
- **Controller & Library (15 Controller + `MidtransService`)**: `Home`, `AuthController`, `CartController`, `OrderController`, `PaymentController`, `FavoriteController`, `ReviewController`, `BookingController`, serta 7 controller backoffice di `App\Controllers\Admin` (`DashboardController`, `CategoryController`, `MenuController`, `OrderController`, `ReservationController`, `ReportController`, `UserController`).
- **Payment Gateway (Mode Demo & Midtrans API)**: Mendukung QRIS (kode QR scannable), Transfer Bank Virtual Account (BCA, BNI, BRI, Mandiri Bill, Permata, CIMB), E-Wallet (GoPay, ShopeePay, DANA, OVO), serta Tunai/COD untuk pesanan maupun DP booking tempat.

### 4.2 Implementasi Database & Frontend
Skema 10 tabel lengkap tersedia dalam `02_DATABASE/database.sql` (serta `02_DATABASE/update_database_payment.sql`) maupun 10 file Migration & `FoodOrderSeeder` (6 kategori termasuk *Makanan Western*, 16 menu dengan fotografi asli, 3 voucher promo, 3 reservasi contoh, 4 akun demo, dan 6 transaksi contoh). Dokumentasi screenshot lengkap tersimpan di `03_DOKUMENTASI/Screenshot/`.

---

## BAB V — PENGUJIAN SISTEM

Pengujian dilakukan menggunakan **Black-Box Functional Testing** dan **Automated Feature Testing (PHPUnit 10.5)** pada berkas `tests/feature/FoodOrderTest.php` dan `tests/feature/PaymentGatewayTest.php`:
- `testHomeCatalogLoadsAndFilters` — **Lulus**
- `testAuthenticationLoginAndRegister` — **Lulus**
- `testRoleBasedAuthorizationGuards` — **Lulus**
- `testAdminCrudCategoriesMenusAndUsers` — **Lulus**
- `testCustomerCartCheckoutCancelAndKasirOrderFlow` — **Lulus**
- `testOrderCancellationRestoresMenuStock` — **Lulus**
- `testLiveSearchPriceFilterStepperFavoritesVoucherReorderAndReviews` — **Lulus**
- `testTableBookingAndWesternMenuCatalog` — **Lulus**
- `testEnabledPaymentsMappingAndOrderPayloadBalance` — **Lulus**
- `testSwitchOrderToCashAndWebhookNotificationForOrderAndBooking` — **Lulus**
- `testDemoModeOrderAndBookingPaymentsWorkForAllChannels` — **Lulus**

**Ringkasan Output PHPUnit**: `OK (15 tests, 185 assertions)` tanpa warning maupun error.

---

## BAB VI — KESIMPULAN DAN SARAN

### 6.1 Kesimpulan
1. Aplikasi web **ManganRek (FOODORDER)** berhasil dibangun menggunakan CodeIgniter 4, MySQL/MariaDB (**10 tabel berelasi**), dan Bootstrap 5 dengan tampilan responsif *Dual Light/Dark Mode* serta identitas visual Batik Jawa, dan telah di-deploy pada https://manganrek.freedev.app.
2. Seluruh fitur — CRUD master data, autentikasi & otorisasi 3 role, live search, filter harga & kategori (*Nusantara & Western*), keranjang & stepper, checkout (QR meja, varian, add-on, voucher, ongkir), payment gateway multi-kanal (QRIS, Virtual Account, E-Wallet, Tunai), pelacakan pesanan, pesan lagi, favorit, rating & ulasan, **booking tempat ber-DP**, dashboard grafik, cetak struk, dan laporan CSV/PDF — terverifikasi melalui PHPUnit (`15 tests, 185 assertions` lulus).

### 6.2 Saran Pengembangan
1. Aktivasi akun *Midtrans Production* untuk memproses transaksi pembayaran dana riil di lingkungan produksi.
2. Penambahan notifikasi real-time WhatsApp Gateway saat pesanan siap atau booking meja dikonfirmasi kasir.
