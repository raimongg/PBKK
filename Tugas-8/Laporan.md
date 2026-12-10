# Laporan Tugas — Aplikasi Toko Online ShopEase Berbasis CodeIgniter 4

| Keterangan | Detail |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Topik** | Aplikasi Toko Online ShopEase Berbasis CodeIgniter 4 (PRD v1.0) |
| **Nama** | Raihan Rasyid Ramadhan |
| **NRP** | 5025241224 |
| **Kelas** | PBKK D |
| **Environment** | PHP `8.5.13` · Composer · CodeIgniter `4.7.7` · MariaDB `11.4.14` (MySQLi) · SQLite3 (PHPUnit `10.5.67`) |

---

## Daftar Isi

1. [Ringkasan Proyek & Pemetaan PRD](#1-ringkasan-proyek--pemetaan-prd)
2. [Arsitektur & Implementasi CodeIgniter 4 (`shopease`)](#2-arsitektur--implementasi-codeigniter-4-shopease)
   - [2.1 Instalasi, Konfigurasi & Database Migration / Seeder](#21-instalasi-konfigurasi--database-migration--seeder)
   - [2.2 Router & Controller](#22-router--controller)
   - [2.3 View Bootstrap 5 & Design System (Light/Dark Mode)](#23-view-bootstrap-5--design-system-lightdark-mode)
   - [2.4 Panel Operasional Admin & Operator](#24-panel-operasional-admin--operator)
   - [2.5 Model, Query Builder, Join, Paginasi & CRUD](#25-model-query-builder-join-paginasi--crud)
   - [2.6 File Upload Aman & Validasi Gambar](#26-file-upload-aman--validasi-gambar)
   - [2.7 Hak Akses User, Session, CSRF & RoleFilter](#27-hak-akses-user-session-csrf--rolefilter)
3. [Alur Transaksi, Checkout Atomik & Diagram Sistem](#3-alur-transaksi-checkout-atomik--diagram-sistem)
4. [Akun Demo & Data Awal (Seed Data)](#4-akun-demo--data-awal-seed-data)
5. [Hasil Pengujian & Verifikasi](#6-hasil-pengujian--verifikasi)

---

## 1. Ringkasan Proyek & Pemetaan PRD

Aplikasi web **ShopEase** dibangun menggunakan **CodeIgniter 4.7.7**, **MariaDB/MySQL (`db_shopease`)**, dan **Bootstrap 5.3** mengikuti seluruh spesifikasi **Product Requirement Document (PRD) ShopEase v1.0** dengan 3 peran pengguna: `customer`, `operator`, dan `admin`.

```text
shopease/
├── app/
│   ├── Config/                  # App, Database, Filters, Pager, Routes, Security, ShopEase
│   ├── Controllers/             # Home, Auth, Product, Cart, Address, Checkout, Order + Admin/*
│   ├── Database/
│   │   ├── Migrations/          # 2026-11-04-000001_CreateShopEaseTables.php (11 tabel)
│   │   └── Seeds/               # ShopEaseSeeder.php (akun demo, kategori, produk, order)
│   ├── Filters/                 # AuthFilter.php, RoleFilter.php
│   ├── Helpers/                 # shopease_helper.php
│   ├── Models/                  # 11 Model CI4
│   ├── Services/                # OrderService.php, UploadService.php
│   └── Views/                   # layouts/, auth/, frontend/, admin/, errors/, Pagers/
├── database/
│   └── db_shopease.sql          # Dump skema + seed data MySQL/MariaDB siap impor
├── docs/
│   ├── DIAGRAMS.md              # Use Case, Activity, State Diagram & ERD
│   └── TEST_CASES.md            # Matriks pengujian AC-01 s.d. AC-14
├── public/
│   ├── assets/                  # shopease.css, shopease-ui.js, hero-shopease.jpg
│   └── uploads/
│       ├── .htaccess            # Blokir eksekusi script pada folder upload
│       └── products/            # 12 foto studio produk (seed_*.png & upload admin)
├── tests/
│   ├── unit/OrderServiceUnitTest.php
│   └── feature/
│       ├── CheckoutAndOrderLifecycleTest.php
│       └── SecurityAndRbacTest.php
├── writable/uploads/payments/   # Bukti pembayaran di luar webroot (akses terotorisasi)
├── DESIGN.md                    # Arah desain Editorial Retail Hangat
├── README.md                    # Panduan ringkas proyek
└── Laporan.md                   # Laporan tugas ini
```

### Pemetaan Kebutuhan Fungsional & Aturan Bisnis PRD

| No | Area PRD | Cakupan ID | Penerapan pada Proyek ShopEase |
| :-: | --- | --- | --- |
| 1 | **Autentikasi & RBAC** | FR-001 s.d. FR-004, BR-001, BR-006, BR-007 | Registrasi, login (pesan error generik), logout `POST`, password hash `PASSWORD_DEFAULT`, session, CSRF global, serta `AuthFilter` & `RoleFilter` (`403` lintas-role). |
| 2 | **Manajemen Katalog & Upload** | FR-005 s.d. FR-007, BR-002 | CRUD Kategori & Produk di namespace `App\Controllers\Admin`, validasi upload gambar (`UploadService`), proteksi relasi hapus kategori & nonaktif otomatis produk bertransaksi. |
| 3 | **Storefront & Keranjang** | FR-008 s.d. FR-011, FR-020, BR-002, BR-003 | Beranda Split Hero + Indeks Kategori + Sorotan Produk, Katalog (pencarian, filter kategori, sorting, pagination), Detail Produk, dan Keranjang dengan validasi stok server-side. |
| 4 | **Checkout & Transaksi** | FR-012, FR-013, BR-004, BR-005, BR-009, BR-010 | Buku alamat, 3 layanan ongkir tarif tetap (`Hemat Rp 10.000`, `Reguler Rp 15.000`, `Ekspres Rp 30.000`), token anti double-submit, `DB Transaction` + `FOR UPDATE`, snapshot harga di `order_items`, pengurangan stok atomik. |
| 5 | **Pembayaran & Verifikasi** | FR-014, FR-015, BR-007, BR-008 | Upload bukti bayar manual ke `writable/uploads/payments/` (akses terotorisasi `/payments/proof/{id}`), verifikasi/penolakan khusus Admin, pemisahan atribut `payment_status` dan `order_status`. |
| 6 | **Pengiriman, Riwayat & Audit** | FR-016, FR-017, BR-011, BR-012 | Input kurir, nomor resi, dan status pengiriman oleh Admin/Operator, konfirmasi terima barang oleh Customer, pembatalan pesanan belum bayar (stok kembali), dan audit log `order_status_logs`. |
| 7 | **Dashboard & Laporan** | FR-018, FR-019 | Dashboard KPI Admin (penjualan terverifikasi, antrean verifikasi, produk aktif, customer, stok menipis) serta Laporan Penjualan berfilter periode/status + ekspor CSV. |

---

## 2. Arsitektur & Implementasi CodeIgniter 4 (`shopease`)

### 2.1 Instalasi, Konfigurasi & Database Migration / Seeder

1. **Instalasi via Composer:**
   ```powershell
   composer create-project codeigniter4/appstarter shopease
   ```
   Versi yang terpasang: **CodeIgniter v4.7.7** dan **PHPUnit 10.5.67**.

2. **Konfigurasi `.env` & `app/Config/App.php`:**
   * `CI_ENVIRONMENT = development`
   * `app.baseURL = 'http://localhost:8081/'`
   * `app.indexPage = ''` dan `app.appTimezone = 'Asia/Jakarta'`
   * Database default menggunakan **MySQLi** (`127.0.0.1:3306`, database `db_shopease`, charset `utf8mb4`), sementara grup `$tests` pada `app/Config/Database.php` memakai **SQLite3 `:memory:`** agar seluruh automated test berjalan terisolasi tanpa mengubah data MySQL lokal.

3. **Database Migration & Seeder (11 Tabel di `db_shopease`):**
   Seluruh tabel dibuat melalui `app/Database/Migrations/2026-11-04-000001_CreateShopEaseTables.php` dengan tipe `DECIMAL(12,2)` untuk nilai uang, indeks pada kolom pencarian/unik, dan relasi *Foreign Key*:

   | No | Tabel | Kolom Utama & Relasi |
   | :-: | --- | --- |
   | 1 | `users` | `id` (PK), `name`, `email` (UNIQUE), `password_hash`, `role` (`customer`/`operator`/`admin`), `phone`, `is_active`, `created_at`, `updated_at` |
   | 2 | `categories` | `id` (PK), `name`, `slug` (UNIQUE), `description`, `is_active`, `created_at`, `updated_at` |
   | 3 | `products` | `id` (PK), `category_id` (FK -> `categories.id`), `name`, `slug` (UNIQUE), `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at` |
   | 4 | `carts` | `id` (PK), `user_id` (UNIQUE, FK -> `users.id`), `created_at`, `updated_at` |
   | 5 | `cart_items` | `id` (PK), `cart_id` (FK -> `carts.id`), `product_id` (FK -> `products.id`), `quantity`, UNIQUE `(cart_id, product_id)` |
   | 6 | `addresses` | `id` (PK), `user_id` (FK -> `users.id`), `recipient_name`, `phone`, `address`, `city`, `province`, `postal_code`, `is_default` |
   | 7 | `orders` | `id` (PK), `user_id` (FK), `address_id` (FK), `order_number` (UNIQUE), `order_date`, `shipping_service`, `subtotal`, `shipping_cost`, `total`, `order_status`, `notes` |
   | 8 | `order_items` | `id` (PK), `order_id` (FK), `product_id` (FK), `product_name` (snapshot), `price` (snapshot), `quantity`, `subtotal` |
   | 9 | `payments` | `id` (PK), `order_id` (UNIQUE, FK), `method`, `amount`, `proof_file`, `payment_status`, `rejection_reason`, `verified_by` (FK -> `users.id`), `verified_at` |
   | 10 | `shipments` | `id` (PK), `order_id` (UNIQUE, FK), `courier`, `tracking_number`, `shipment_status`, `shipped_at`, `delivered_at`, `updated_by` (FK -> `users.id`) |
   | 11 | `order_status_logs` | `id` (PK), `order_id` (FK), `entity_type`, `from_status`, `to_status`, `changed_by` (FK -> `users.id`), `note`, `created_at` |

   Eksekusi migrasi dan seeding:
   ```powershell
   php spark migrate
   php spark db:seed ShopEaseSeeder
   ```
   Dump struktur dan seed data juga telah diekspor ke `database/db_shopease.sql` agar siap diimpor langsung melalui phpMyAdmin atau MySQL CLI.

---

### 2.2 Router & Controller

Routing didefinisikan di `app/Config/Routes.php` dengan pemisahan rute publik, autentikasi, grup `customer`, grup khusus `admin`, dan grup operasional `admin,operator`:

```php
// Publik / Storefront
$routes->get('/', 'HomeController::index');
$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');

// Autentikasi
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// File bukti pembayaran (terproteksi kepemilikan/role)
$routes->get('payments/proof/(:num)', 'OrderController::paymentProof/$1', ['filter' => 'auth']);

// Area Customer (hanya role customer)
$routes->group('', ['filter' => 'role:customer'], static function (RouteCollection $routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');

    $routes->get('addresses', 'AddressController::index');
    $routes->post('addresses', 'AddressController::store');
    $routes->post('addresses/(:num)/default', 'AddressController::setDefault/$1');
    $routes->post('addresses/(:num)/delete', 'AddressController::delete/$1');

    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/process', 'CheckoutController::process');

    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::uploadPayment/$1');
    $routes->post('orders/(:num)/complete', 'OrderController::confirmComplete/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');
});

// Area Admin (khusus Administrator)
$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/(:num)/edit', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/(:num)/update', 'Admin\CategoryController::update/$1');
    $routes->post('categories/(:num)/toggle', 'Admin\CategoryController::toggle/$1');
    $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1');

    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->get('products/(:num)/edit', 'Admin\ProductController::edit/$1');
    $routes->post('products/(:num)/update', 'Admin\ProductController::update/$1');
    $routes->post('products/(:num)/toggle', 'Admin\ProductController::toggle/$1');
    $routes->post('products/(:num)/delete', 'Admin\ProductController::delete/$1');

    $routes->post('orders/(:num)/verify-payment', 'Admin\OrderController::verifyPayment/$1');
    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users/(:num)/toggle', 'Admin\UserController::toggle/$1');
    $routes->get('reports', 'Admin\ReportController::index');
    $routes->get('reports/export', 'Admin\ReportController::exportCsv');
});

// Area Operasional Pesanan (Administrator & Operator)
$routes->group('admin', ['filter' => 'role:admin,operator'], static function (RouteCollection $routes) {
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/(:num)', 'Admin\OrderController::show/$1');
    $routes->post('orders/(:num)/fulfillment', 'Admin\OrderController::updateFulfillment/$1');
});
```

---

### 2.3 View Bootstrap 5 & Design System (Light/Dark Mode)

Antarmuka publik (`frontend/home.php`, `frontend/products/*`, `frontend/cart.php`, `frontend/addresses.php`, `frontend/checkout.php`, `frontend/orders/*`, `auth/*`) dibangun dengan **Bootstrap 5.3** dan sistem desain **Editorial Retail Hangat** (`DESIGN.md`):

* `app/Views/layouts/frontend.php`: kerangka utama dengan landmark semantik (`header`, `nav`, `main`, `footer`), tipografi **Bricolage Grotesque** + **DM Sans**, toggle tema **Terang/Gelap** (`data-theme-toggle`), pencarian produk, dan counter keranjang live.
* `app/Views/layouts/partials/flash.php`: notifikasi status (`role="status"` / `role="alert"`) untuk pesan sukses, peringatan, dan daftar error validasi.
* `app/Views/Pagers/bootstrap_full.php`: template paginasi Bootstrap 5 yang didaftarkan sebagai `'bootstrap_full'` di `app/Config/Pager.php`.
* `public/assets/css/shopease.css` & `public/assets/js/shopease-ui.js`: palet kertas hangat (`#F8F5F0` / `#FFFDF9`), tinta arang (`#1C1917`), aksen terakota (`#B84A27` / dark `#E2724D`), mode Gelap terverifikasi WCAG AA, tap target minimal `44px`, indikator kekuatan password pada `/register`, dan dukungan `prefers-reduced-motion`.

---

### 2.4 Panel Operasional Admin & Operator

Panel operasional menggunakan `app/Views/layouts/admin.php` dengan sidebar adaptif berdasarkan `session('user_role')` dan tombol toggle tema Terang/Gelap di topbar:

* **Administrator (`admin`):** Dashboard (4 KPI card: Penjualan Terverifikasi, Total Pesanan, Produk Aktif/Total, Total Customer + tabel pesanan terbaru + ringkasan status + peringatan stok menipis), Manajemen Kategori, Produk & Stok, Pesanan & Pengiriman (termasuk verifikasi/penolakan pembayaran), Manajemen Pengguna, serta Laporan Penjualan + Ekspor CSV.
* **Operator Toko (`operator`):** Akses fokus pada Pesanan & Pengiriman (`/admin/orders`) untuk memproses pesanan yang pembayarannya sudah diverifikasi admin serta mengisi kurir dan nomor resi.

---

### 2.5 Model, Query Builder, Join, Paginasi & CRUD

`app/Models/ProductModel.php` menyaring katalog publik agar hanya menampilkan produk berstatus `active` pada kategori aktif (`BR-002`), lengkap dengan pencarian, filter kategori, sorting, dan paginasi:

```php
public function scopePublicCatalog(?string $search = null, ?string $categorySlug = null, string $sort = 'latest'): self
{
    $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
        ->join('categories', 'categories.id = products.category_id')
        ->where('products.status', 'active')
        ->where('categories.is_active', 1);

    if ($search !== null && trim($search) !== '') {
        $term = trim($search);
        $this->groupStart()
            ->like('products.name', $term)
            ->orLike('products.description', $term)
            ->orLike('categories.name', $term)
            ->groupEnd();
    }

    if ($categorySlug !== null && trim($categorySlug) !== '') {
        $this->where('categories.slug', trim($categorySlug));
    }

    match ($sort) {
        'price_asc'  => $this->orderBy('products.price', 'ASC'),
        'price_desc' => $this->orderBy('products.price', 'DESC'),
        'name_asc'   => $this->orderBy('products.name', 'ASC'),
        default      => $this->orderBy('products.id', 'DESC'),
    };

    return $this;
}
```

Sedangkan `OrderModel::findDetailed()` melakukan `JOIN` lintas 6 tabel (`orders`, `users`, `addresses`, `payments`, `users AS verifier`, `shipments`) ditambah rincian `order_items` dan riwayat `order_status_logs`.

---

### 2.6 File Upload Aman & Validasi Gambar

Seluruh upload gambar produk dan bukti pembayaran diproses terpusat melalui `app/Services/UploadService.php` dengan validasi ukuran (maks. 2 MB), ekstensi, MIME type asli, `getimagesize()`, dan nama acak (`getRandomName()`):

```php
public function validateImage(?UploadedFile $file, bool $required = false): array
{
    if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
        return $required ? ['ok' => false, 'error' => 'File gambar wajib diunggah.'] : ['ok' => true];
    }

    if (! $file->isValid()) {
        return ['ok' => false, 'error' => 'Gagal mengunggah file: ' . $file->getErrorString()];
    }

    if ($file->getSizeByUnit('kb') > self::MAX_SIZE_KB) {
        return ['ok' => false, 'error' => 'Ukuran file maksimal 2 MB.'];
    }

    $ext  = strtolower($file->getClientExtension());
    $mime = strtolower((string) $file->getMimeType());
    if (! in_array($ext, self::ALLOWED_EXTENSIONS, true) || ! in_array($mime, self::ALLOWED_MIMES, true)) {
        return ['ok' => false, 'error' => 'Hanya gambar JPG, PNG, atau WEBP yang diizinkan.'];
    }

    $tmpPath = $file->getTempName();
    if ($tmpPath !== '' && is_file($tmpPath) && @getimagesize($tmpPath) === false) {
        return ['ok' => false, 'error' => 'File bukan gambar yang valid.'];
    }

    return ['ok' => true];
}
```

* Gambar produk disimpan di `public/uploads/products/` dengan `public/uploads/.htaccess` yang menonaktifkan eksekusi PHP/CGI.
* Bukti pembayaran disimpan di luar webroot (`writable/uploads/payments/`) dan disajikan lewat `OrderController::paymentProof()` yang memverifikasi apakah user adalah pemilik order atau staf (`admin`/`operator`).

---

### 2.7 Hak Akses User, Session, CSRF & RoleFilter

* **Registrasi & Login (`AuthController`):** Password di-hash menggunakan `password_hash($password, PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`. Kegagalan login menampilkan pesan generik (`Email atau password tidak valid.`) agar tidak membocorkan keberadaan email.
* **CSRF Protection:** Filter `'csrf'` aktif secara global pada `app/Config/Filters.php` dengan proteksi berbasis session dan `<?= csrf_field() ?>` di seluruh form `POST`.
* **Otorisasi Role (`app/Filters/RoleFilter.php`):** Menolak akses lintas-role dengan HTTP `403 Forbidden` dan otomatis mengeluarkan sesi jika akun dinonaktifkan admin:

```php
public function before(RequestInterface $request, $arguments = null)
{
    $session = session();
    if (! $session->get('is_logged_in')) {
        $session->set('intended_url', current_url());
        return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $userId = (int) $session->get('user_id');
    if ($userId > 0) {
        $user = (new \App\Models\UserModel())->find($userId);
        if ($user === null || (int) $user['is_active'] !== 1) {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.');
        }
    }

    $allowedRoles = is_array($arguments) ? $arguments : [];
    $userRole     = (string) $session->get('user_role');

    if ($allowedRoles !== [] && ! in_array($userRole, $allowedRoles, true)) {
        return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', [
            'message' => 'Anda tidak memiliki hak akses ke halaman atau tindakan ini.',
        ]));
    }

    return null;
}
```

---

## 3. Alur Transaksi, Checkout Atomik & Diagram Sistem

Seluruh transaksi pesanan dikelola oleh `app/Services/OrderService.php`:
* **Checkout Transaksional (`createOrderFromCart`)**: Memvalidasi token anti double-submit, mengunci stok produk (`FOR UPDATE` pada MySQLi), memastikan produk aktif & stok mencukupi, menghitung ulang subtotal & total di server (dengan tarif ongkir dari `Config\ShopEase`: **Hemat Rp 10.000**, **Reguler Rp 15.000**, **Ekspres Rp 30.000**), menyimpan snapshot `product_name` & `price` di `order_items`, membuat baris awal `payments` (`unpaid`) & `shipments` (`pending`), mengurangi stok, mencatat `order_status_logs`, dan mengosongkan keranjang dalam satu transaksi atomik.
* **Pemisahan Status & Validasi Transisi**: `payment_status` (`unpaid` -> `submitted` -> `verified`/`rejected`) dikelola terpisah dari `order_status` (`pending_payment` -> `waiting_verification` -> `processing` -> `shipped` -> `completed` / `cancelled`). Pembatalan pesanan sebelum dibayar otomatis mengembalikan stok produk.

### Entity Relationship Diagram (`db_shopease`, 11 Tabel)

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : "memiliki"
    USERS ||--o| CARTS : "memiliki"
    USERS ||--o{ ORDERS : "membuat"
    USERS ||--o{ PAYMENTS : "memverifikasi"
    USERS ||--o{ SHIPMENTS : "memperbarui"
    USERS ||--o{ ORDER_STATUS_LOGS : "mencatat"
    CATEGORIES ||--o{ PRODUCTS : "mengelompokkan"
    CARTS ||--o{ CART_ITEMS : "berisi"
    PRODUCTS ||--o{ CART_ITEMS : "dimasukkan"
    ADDRESSES ||--o{ ORDERS : "tujuan"
    ORDERS ||--|{ ORDER_ITEMS : "rincian_snapshot"
    PRODUCTS ||--o{ ORDER_ITEMS : "direferensikan"
    ORDERS ||--|| PAYMENTS : "pembayaran"
    ORDERS ||--|| SHIPMENTS : "pengiriman"
    ORDERS ||--o{ ORDER_STATUS_LOGS : "riwayat_status"
```

### Use Case & Alur Transaksi

```mermaid
flowchart TD
    Start([Customer di Katalog]) --> Cart["Tambah ke Keranjang (cek stok & status aktif)"]
    Cart --> Checkout["Checkout: Pilih Alamat & Kurir (Hemat/Reguler/Ekspres)"]
    Checkout --> Tx{"DB Transaction: Stok Cukup & Produk Aktif?"}
    Tx -- Tidak --> Rollback["Rollback & Tampilkan Error"]
    Tx -- Ya --> OrderCreated["Order + Snapshot Order Items + Stok Berkurang"]
    OrderCreated --> Upload["Customer Unggah Bukti Transfer Manual"]
    Upload --> Verify{"Admin Verifikasi Pembayaran"}
    Verify -- Tolak --> Rejected["payment=rejected, order=pending_payment"]
    Rejected --> Upload
    Verify -- Setujui --> Processing["payment=verified, order=processing"]
    Processing --> Ship["Operator/Admin Input Kurir & Nomor Resi -> shipped"]
    Ship --> Complete["Customer Konfirmasi Diterima -> completed"]
```

---

## 4. Akun Demo & Data Awal (Seed Data)

Data awal yang dihasilkan oleh `ShopEaseSeeder` dan `database/db_shopease.sql` mencakup **4 akun pengguna**, **5 kategori aktif**, **12 produk** (11 aktif beserta foto studio sesuai nama barang + 1 produk nonaktif untuk pengujian `AC-04`), **2 alamat**, serta **3 pesanan contoh** lintas status (`completed`, `waiting_verification`, dan `pending_payment`).

| Role | Nama | Email | Password | Portal Awal |
| --- | --- | --- | --- | --- |
| `admin` | Administrator ShopEase | `admin@shopease.test` | `Admin123!` | `/admin` |
| `operator` | Rina Operator Toko | `operator@shopease.test` | `Operator123!` | `/admin/orders` |
| `customer` | Budi Santoso | `budi@shopease.test` | `Customer123!` | `/` |
| `customer` | Siti Aminah | `siti@shopease.test` | `Customer123!` | `/` |

---

## 5. Hasil Pengujian & Verifikasi

Pengujian dilakukan melalui **PHPUnit 10.5.67**, pengujian **HTTP live** terhadap MariaDB `db_shopease`, serta **click-through langsung di browser** (Desktop `1280×800`, Mobile `375×812`, Mode Terang & Gelap):

| Pengujian | Cakupan & Bukti | Hasil |
| --- | --- | :-: |
| `php spark migrate` & `db:seed` | 11 tabel `db_shopease` terbentuk + 4 akun, 5 kategori, 12 produk, 3 pesanan | **PASS** |
| **PHPUnit Automated Suite** | `OrderServiceUnitTest` (7) + `CheckoutAndOrderLifecycleTest` (5) + `SecurityAndRbacTest` (8) = **20 tests, 101 assertions** | **PASS** |
| **Live HTTP Check (`:8081`)** | 20/20 URL halaman publik, CSS, JS, hero & seluruh foto produk mengembalikan `HTTP 200` | **PASS** |
| **Produk Nonaktif (`AC-04`)** | Produk `inactive` tidak tampil di `/products` dan halaman detailnya mengembalikan `404` | **PASS** |
| **Checkout, Snapshot & Rollback (`AC-07`–`AC-09`)** | Stok berkurang atomik, snapshot harga/nama tidak berubah saat katalog diedit, stok kurang otomatis rollback | **PASS** |
| **Verifikasi Pembayaran & Pengiriman (`AC-11`, `AC-12`)** | Admin tolak/setujui bukti bayar, Operator input kurir & resi, Customer konfirmasi selesai | **PASS** |
| **Keamanan & RBAC (`AC-10`, `AC-14`)** | Guest redirect `/login`; Customer akses `/admin/*` -> `403`; Operator akses `/admin/products` -> `403`; Customer B lihat order Customer A -> `403`; upload `.php` ditolak | **PASS** |
| **Browser Desktop & Mobile (`AC-13`)** | Desktop `1280×800` & Mobile `375×812`: `0` console error, `0` gambar rusak, `0` horizontal overflow, toggle tema Terang/Gelap bekerja di publik & admin | **PASS** |

### Output Eksekusi PHPUnit

```text
Checkout And Order Lifecycle (Tests\Feature\CheckoutAndOrderLifecycle)
 ✔ Checkout creates order with price snapshot and deducts stock
 ✔ Checkout rejects insufficient stock and rolls back
 ✔ Checkout rejects inactive product
 ✔ Full payment verification and fulfillment lifecycle
 ✔ Cancel unpaid order restores stock

Order Service Unit (Tests\Unit\OrderServiceUnit)
 ✔ Calculate item subtotal returns exact value
 ✔ Calculate item subtotal rejects zero or negative quantity
 ✔ Calculate item subtotal rejects negative price
 ✔ Calculate order totals recalculates server side
 ✔ Order status state transitions are validated
 ✔ Resolve shipping options
 ✔ Upload service rejects php script upload

Security And Rbac (Tests\Feature\SecurityAndRbac)
 ✔ Inactive product does not appear in catalog and returns 404
 ✔ Login failure uses generic error message
 ✔ Guest cannot access private customer or admin pages
 ✔ Customer is forbidden from admin endpoints
 ✔ Operator can access orders but is forbidden from admin only routes
 ✔ Customer cannot view another customers order
 ✔ Admin can access dashboard products and reports
 ✔ Customer registration stores hashed password

OK (20 tests, 101 assertions)
```

### Lampiran Tangkapan Layar Halaman Web

> **Panduan menaruh screenshot:** Simpan gambar tangkapan layar ke folder `screenshots/` sesuai nama file di bawah (atau langsung *drag & drop* gambar ke GitHub editor di bawah setiap poin).

#### A. Halaman Publik & Storefront Customer
1. **Beranda ShopEase (Mode Terang)**
<img width="687" height="1600" alt="image" src="https://github.com/user-attachments/assets/45bbeea7-d623-4d02-b490-461838945019" />


3. **Katalog Produk, Pencarian, Filter Kategori & Pagination**
<img width="1452" height="1600" alt="image" src="https://github.com/user-attachments/assets/aca7c4ea-b124-4b0b-a812-cceab4b20661" />


4. **Detail Produk & Tambah ke Keranjang**
<img width="3795" height="4218" alt="image" src="https://github.com/user-attachments/assets/b86f7b53-5d2c-4564-98f1-37602fa875ac" />


5. **Halaman Login & Registrasi Customer (dengan Password Strength Meter)**
<img width="3828" height="1995" alt="image" src="https://github.com/user-attachments/assets/3d9acd5c-168d-4b1e-a56b-62a99d7c7649" />


#### B. Alur Belanja, Checkout & Pesanan Customer
6. **Keranjang Belanja & Buku Alamat Pengiriman**
<img width="3837" height="1983" alt="image" src="https://github.com/user-attachments/assets/11af35ff-24d2-4787-89a0-a95b38a0e95c" />


7. **Halaman Checkout (Pilihan Alamat & Kurir Hemat/Reguler/Ekspres)**
<img width="3837" height="1974" alt="image" src="https://github.com/user-attachments/assets/045612b6-5ca5-4793-86b2-27b02c6e8e66" />

#### C. Panel Operasional Administrator & Operator Toko
8. **Dashboard Administrator (KPI Statistik, Pesanan Terbaru & Stok Menipis)**
<img width="3795" height="2550" alt="image" src="https://github.com/user-attachments/assets/6f5bdaef-63a7-430e-a1bb-44da3b772ebb" />


---
