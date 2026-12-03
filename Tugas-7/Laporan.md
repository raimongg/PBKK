# Laporan Tugas Pertemuan 9 — Pengenalan Framework CodeIgniter 4

| Keterangan | Detail |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Topik** | Pertemuan 9 — Pengenalan Framework CodeIgniter 4 (Latihan 1 & Latihan 2) |
| **Nama** | Raihan Rasyid Ramadhan |
| **NRP** | 5025241224 |
| **Kelas** | PBKK D |
| **Environment** | PHP `8.5.13` · Composer `2.11.3` · CodeIgniter `4.7.6` · SQLite3 / MySQLi |

---

## Daftar Isi

1. [Ringkasan Proyek & Pemetaan Materi](#1-ringkasan-proyek--pemetaan-materi)
2. [Latihan 1 — Portal Artikel & Berita Kampus (`latihan1-portal-artikel`)](#2-latihan-1--portal-artikel--berita-kampus-latihan1-portal-artikel)
   - [2.1 Instalasi & Konfigurasi CodeIgniter 4](#21-instalasi--konfigurasi-codeigniter-4)
   - [2.2 Router & Controller](#22-router--controller)
   - [2.3 View Bootstrap 4 (Layout & Partial)](#23-view-bootstrap-4-layout--partial)
   - [2.4 Template SB Admin 2](#24-template-sb-admin-2)
   - [2.5 Model, Query Builder, Join, Paginasi & CRUD](#25-model-query-builder-join-paginasi--crud)
   - [2.6 File Upload & Validasi Gambar](#26-file-upload--validasi-gambar)
   - [2.7 Hak Akses User, Session & AuthFilter](#27-hak-akses-user-session--authfilter)
3. [Latihan 2A — Sistem Perpustakaan Digital / E-Library (`latihan2-elibrary`)](#3-latihan-2a--sistem-perpustakaan-digital--e-library-latihan2-elibrary)
4. [Latihan 2B — Katalog & Pemesanan Coffee Shop "Kopi Nusantara" (`latihan2-coffeeshop`)](#4-latihan-2b--katalog--pemesanan-coffee-shop-kopi-nusantara-latihan2-coffeeshop)
5. [Cara Menjalankan Aplikasi](#5-cara-menjalankan-aplikasi)
6. [Hasil Pengujian & Verifikasi](#6-hasil-pengujian--verifikasi)
7. [Kesimpulan](#7-kesimpulan)

---

## 1. Ringkasan Proyek & Pemetaan Materi

Pada Tugas Pertemuan 9 ini dibangun **3 proyek CodeIgniter 4.7.6** secara terpisah dalam satu direktori tugas (`pbkk-week09`):

```text
pbkk-week09/
├── latihan1-portal-artikel/    # Latihan 1: Portal Artikel & Berita Kampus (Port 8081)
├── latihan2-elibrary/          # Latihan 2A: Sistem Perpustakaan Digital / E-Library (Port 8082)
├── latihan2-coffeeshop/        # Latihan 2B: Katalog & Pemesanan Coffee Shop (Port 8083)
├── run-latihan1.ps1            # Launcher cepat Latihan 1
├── run-latihan2-elibrary.ps1   # Launcher cepat Latihan 2A
├── run-latihan2-coffeeshop.ps1 # Launcher cepat Latihan 2B
├── README.md                   # Panduan ringkas proyek
└── laporan.md                  # Laporan praktikum ini
```

### Pemetaan 7 Topik Latihan 1

| No | Topik Latihan 1 | Penerapan pada Proyek |
| :-: | --- | --- |
| 1 | **Instalasi dan konfigurasi CI** | Instalasi CodeIgniter `4.7.6` lewat Composer (`codeigniter4/appstarter`), konfigurasi `.env` (`baseURL`, `indexPage`, database), serta Migration & Seeder di ketiga proyek. |
| 2 | **Router dan Controller** | `app/Config/Routes.php` memakai route group (`admin`, `user`/`member`/`customer`), namespace `App\Controllers\Admin`, parameter `(:num)`, dan filter per group. |
| 3 | **View Bootstrap** | Beranda, katalog/etalase, detail, keranjang, login, dan register memakai **Bootstrap 4.6** dengan pemecahan `layouts/public.php` dan `partials/` (`navbar`, `footer`, `alerts`, `pager_bootstrap4`). |
| 4 | **SB Admin** | Panel memakai layout `layouts/admin.php` berbasis **SB Admin 2** dengan sidebar dinamis per role (`partials/admin_sidebar.php`), topbar, statistik KPI card, dan tabel data. |
| 5 | **Model dan CRUD** | Model CI4 dilengkapi aturan validasi, Query Builder, `JOIN` antar tabel, paginasi Bootstrap 4 (`bootstrap_full`), dan CRUD penuh untuk semua master data. |
| 6 | **File Upload** | Upload thumbnail artikel, avatar/foto anggota, cover buku, dan foto menu dengan validasi `is_image`, `max_size[2048]`, serta `mime_in[image/jpg,image/jpeg,image/png,image/webp]`. |
| 7 | **Hak Akses User** | Login & Register memakai `password_hash()` / `password_verify()`, session, CSRF global, serta `AuthFilter` berparameter role (`auth:admin`, `auth:user`, `auth:member`, `auth:customer`). |

---

## 2. Latihan 1 — Portal Artikel & Berita Kampus (`latihan1-portal-artikel`)

Proyek Latihan 1 dirancang khusus untuk mendemonstrasikan seluruh 7 topik dasar pengenalan CodeIgniter 4 dalam sebuah aplikasi **Portal Artikel & Berita Kampus** yang memiliki dua peran pengguna: `admin` dan `user`.

### 2.1 Instalasi & Konfigurasi CodeIgniter 4

1. **Instalasi via Composer:**
   ```powershell
   composer create-project codeigniter4/appstarter latihan1-portal-artikel
   ```
   Versi yang terpasang: **CodeIgniter v4.7.6**.

2. **Konfigurasi `.env`:**
   * `CI_ENVIRONMENT = development`
   * `app.baseURL = 'http://localhost:8081/'`
   * `app.indexPage = ''` (juga diatur pada `app/Config/App.php` agar URL bersih tanpa `index.php`)
   * Database default menggunakan **SQLite3** (`writable/latihan1.sqlite` dengan `foreignKeys = true`) agar langsung siap dijalankan tanpa server MySQL eksternal, disertai blok konfigurasi **MySQLi** (`db_latihan1_portal`) yang siap diaktifkan di `.env`.

3. **Database Migration & Seeder:**
   Tiga tabel dibuat melalui `app/Database/Migrations/`:

   | Migration | Tabel | Kolom Utama & Relasi |
   | --- | --- | --- |
   | `2026-01-01-000001_CreateUsersTable` | `users` | `id` (PK), `name`, `email` (UNIQUE), `password`, `role` (`admin`/`user`), `avatar`, `created_at`, `updated_at` |
   | `2026-01-01-000002_CreateCategoriesTable` | `categories` | `id` (PK), `name`, `slug` (UNIQUE), `description`, `created_at`, `updated_at` |
   | `2026-01-01-000003_CreateArticlesTable` | `articles` | `id` (PK), `category_id` (FK → `categories.id`), `user_id` (FK → `users.id`), `title`, `slug` (UNIQUE), `summary`, `content`, `thumbnail`, `status` (`draft`/`published`), `created_at`, `updated_at` |

   Eksekusi migrasi dan pengisian data awal (`DatabaseSeeder` memanggil `UserSeeder`, `CategorySeeder`, `ArticleSeeder`):
   ```powershell
   php -d extension=intl -d extension=gd spark migrate
   php -d extension=intl -d extension=gd spark db:seed DatabaseSeeder
   ```
   Seeder menghasilkan 2 akun pengguna (`admin@portal.test` dan `user@portal.test`), 4 kategori (`Teknologi`, `Akademik`, `Kemahasiswaan`, `Tutorial CI4`), dan 8 artikel dengan thumbnail PNG hasil PHP GD.

---

### 2.2 Router & Controller

Routing didefinisikan di `app/Config/Routes.php` menggunakan pemisahan route publik, autentikasi, serta route group ber-namespace dan ber-filter untuk `admin` dan `user`:

```php
// Public & Auth routes
$routes->get('/', 'Home::index');
$routes->get('artikel/(:num)', 'Home::detail/$1');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Admin routes (protected by auth:admin)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    $routes->get('articles', 'ArticleController::index');
    $routes->get('articles/create', 'ArticleController::create');
    $routes->post('articles/store', 'ArticleController::store');
    $routes->get('articles/edit/(:num)', 'ArticleController::edit/$1');
    $routes->post('articles/update/(:num)', 'ArticleController::update/$1');
    $routes->post('articles/delete/(:num)', 'ArticleController::delete/$1');

    $routes->get('users', 'UserController::index');
    $routes->post('users/delete/(:num)', 'UserController::delete/$1');
});

// User routes (protected by auth:user)
$routes->group('user', ['namespace' => 'App\Controllers\User', 'filter' => 'auth:user'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('articles', 'ArticleController::index');
    $routes->get('articles/create', 'ArticleController::create');
    $routes->post('articles/store', 'ArticleController::store');
    $routes->get('articles/edit/(:num)', 'ArticleController::edit/$1');
    $routes->post('articles/update/(:num)', 'ArticleController::update/$1');
    $routes->post('articles/delete/(:num)', 'ArticleController::delete/$1');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
});
```

---

### 2.3 View Bootstrap 4 (Layout & Partial)

Halaman publik (`home/index.php`, `home/detail.php`, `auth/login.php`, `auth/register.php`) dibangun memakai **Bootstrap 4.6** dengan pemisahan komponen agar mudah dirawat:

* `app/Views/layouts/public.php` — kerangka utama HTML, CDN Bootstrap 4 & FontAwesome 5, slot `$this->renderSection('content')`.
* `app/Views/partials/navbar.php` — navigasi publik adaptif (menampilkan tautan Dashboard & Logout jika sudah login, atau Login & Register jika tamu).
* `app/Views/partials/footer.php` — footer seragam.
* `app/Views/partials/alerts.php` — komponen flash message (`success`, `error`, dan daftar `errors` validasi).
* `app/Views/partials/pager_bootstrap4.php` — template paginasi Bootstrap 4 yang didaftarkan sebagai `'bootstrap_full'` di `app/Config/Pager.php`.

---

### 2.4 Template SB Admin 2

Panel pengelolaan untuk `admin` dan `user` menggunakan **SB Admin 2** (`app/Views/layouts/admin.php`) dengan komponen modular:

* `app/Views/partials/admin_sidebar.php` — sidebar dinamis berdasarkan `session('role')`:
  * **Admin:** Dashboard, Kelola Kategori, Kelola Artikel, Kelola Pengguna, Lihat Portal.
  * **User:** Dashboard, Artikel Saya, Profil & Avatar, Lihat Portal.
* `app/Views/partials/admin_topbar.php` — topbar menampilkan nama, role, avatar pengguna, dan tombol logout.
* **Dashboard KPI Cards & Tabel:** menampilkan 4 kartu statistik (Total Artikel, Total Kategori, Total Pengguna, Artikel Terbit) serta tabel artikel terbaru dengan badge status dan aksi cepat.

---

### 2.5 Model, Query Builder, Join, Paginasi & CRUD

`app/Models/ArticleModel.php` menerapkan validasi model, relasi multi-tabel via `JOIN`, pencarian, filter, dan paginasi bawaan CI4:

```php
public function getArticlesWithRelations(
    ?string $keyword = null,
    ?int $categoryId = null,
    ?string $status = null,
    ?int $userId = null,
    int $perPage = 6
): array {
    $this->select('articles.*, categories.name as category_name, categories.slug as category_slug, users.name as author_name, users.avatar as author_avatar')
        ->join('categories', 'categories.id = articles.category_id')
        ->join('users', 'users.id = articles.user_id');

    if ($keyword !== null && trim($keyword) !== '') {
        $kw = trim($keyword);
        $this->groupStart()
            ->like('articles.title', $kw)
            ->orLike('articles.summary', $kw)
            ->orLike('articles.content', $kw)
            ->orLike('categories.name', $kw)
            ->groupEnd();
    }

    if ($categoryId !== null && $categoryId > 0) {
        $this->where('articles.category_id', $categoryId);
    }

    if ($status !== null && in_array($status, ['draft', 'published'], true)) {
        $this->where('articles.status', $status);
    }

    if ($userId !== null && $userId > 0) {
        $this->where('articles.user_id', $userId);
    }

    return $this->orderBy('articles.created_at', 'DESC')
        ->orderBy('articles.id', 'DESC')
        ->paginate($perPage, 'articles');
}
```

Selain itu, `CategoryModel::getWithArticleCount()` memanfaatkan `LEFT JOIN` dan `GROUP BY` untuk menghitung jumlah artikel pada setiap kategori.

---

### 2.6 File Upload & Validasi Gambar

Pada `Admin\ArticleController`, `User\ArticleController`, dan `User\ProfileController`, berkas gambar divalidasi dengan aturan `is_image`, `max_size`, dan `mime_in` sebelum dipindahkan dengan nama acak (`getRandomName()`):

```php
$file = $this->request->getFile('thumbnail');
if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
    $rules['thumbnail'] = 'uploaded[thumbnail]|is_image[thumbnail]|max_size[thumbnail,2048]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]';
}

if ($file && $file->isValid() && ! $file->hasMoved()) {
    $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles';
    $thumbnailName = $file->getRandomName();
    $file->move($uploadDir, $thumbnailName);
}
```

Saat data diperbarui dengan gambar baru atau dihapus, berkas lama hasil upload turut dihapus dengan aman agar tidak meninggalkan file yatim.

---

### 2.7 Hak Akses User, Session & AuthFilter

* **Registrasi & Login (`AuthController`):** password di-hash memakai `password_hash($password, PASSWORD_DEFAULT)` dan diverifikasi memakai `password_verify()`. Session menyimpan `isLoggedIn`, `user_id`, `name`, `email`, `role`, dan `avatar`.
* **CSRF Protection:** filter `'csrf'` diaktifkan secara global pada `app/Config/Filters.php` dan seluruh form `POST` menyertakan `<?= csrf_field() ?>`.
* **Filter Berparameter Role (`app/Filters/AuthFilter.php`):** didaftarkan dengan alias `'auth'` di `app/Config/Filters.php`:

```php
public function before(RequestInterface $request, $arguments = null)
{
    $session = session();

    if (! $session->get('isLoggedIn')) {
        return redirect()->to('/login')
            ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
    }

    if (! empty($arguments)) {
        $userRole = (string) $session->get('role');

        if (! in_array($userRole, $arguments, true)) {
            $targetDashboard = $userRole === 'admin' ? '/admin/dashboard' : '/user/dashboard';

            return redirect()->to($targetDashboard)
                ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }
    }

    return null;
}
```

---

## 3. Latihan 2A — Sistem Perpustakaan Digital / E-Library (`latihan2-elibrary`)

Aplikasi pertama Latihan 2 adalah **Sistem Perpustakaan Digital (E-Library)** untuk pengelolaan katalog buku, anggota perpustakaan, serta alur peminjaman dan pengembalian buku.

### Skema Database (4 Tabel)

```mermaid
erDiagram
    BOOK_CATEGORIES ||--o{ BOOKS : "memiliki"
    BOOKS ||--o{ BORROWINGS : "dipinjam"
    USERS ||--o{ BORROWINGS : "mengajukan"

    USERS {
        int id PK
        string name
        string email
        string password
        string role
        string member_code
        string phone
        string photo
    }
    BOOK_CATEGORIES {
        int id PK
        string name
        string slug
        text description
    }
    BOOKS {
        int id PK
        int category_id FK
        string code
        string title
        string author
        string publisher
        int year
        int stock
        string cover
    }
    BORROWINGS {
        int id PK
        int user_id FK
        int book_id FK
        date borrow_date
        date due_date
        date return_date
        string status
    }
```

### Fitur Utama & Pembagian Role

* **Halaman Publik (Bootstrap 4):**
  * Beranda perpustakaan (`/`), Katalog Buku dengan pencarian & filter kategori + paginasi (`/katalog`), serta halaman Detail Buku (`/buku/(:num)`).
* **Panel Admin / Pustakawan (`auth:admin`, SB Admin 2):**
  * Dashboard dengan 4 KPI card (Total Buku, Kategori, Anggota, Peminjaman Aktif) dan tabel peminjaman terbaru.
  * CRUD **Kategori Buku**, CRUD **Buku** (join kategori, paginasi, upload cover buku ke `public/uploads/books/`), dan CRUD **Anggota** (upload foto anggota ke `public/uploads/members/`).
  * **Manajemen Peminjaman** (4-table `JOIN`: `borrowings` ↔ `books` ↔ `users` ↔ `book_categories`) dengan aksi **Setujui** (otomatis mengurangi `books.stock`), **Kembalikan** (otomatis menambah `books.stock` dan mencatat `return_date`), **Tolak**, dan **Hapus**.
* **Panel Member / Anggota (`auth:member`, SB Admin 2):**
  * Dashboard ringkasan pinjaman, tombol **Ajukan Peminjaman** langsung dari halaman detail buku, riwayat peminjaman, dan edit profil + upload foto.

### Akun Demo E-Library (`http://localhost:8082`)

| Role | Nama | Email | Password |
| --- | --- | --- | --- |
| `admin` | Pustakawan Utama | `admin@elibrary.test` | `admin123` |
| `member` | Siti Rahma (`LIB-2026-001`) | `anggota@elibrary.test` | `anggota123` |
| `member` | Andi Pratama (`LIB-2026-002`) | `andi@elibrary.test` | `anggota123` |

---

## 4. Latihan 2B — Katalog & Pemesanan Coffee Shop "Kopi Nusantara" (`latihan2-coffeeshop`)

Aplikasi kedua Latihan 2 adalah **Katalog & Pemesanan Coffee Shop ("Kopi Nusantara")** yang menyediakan etalase produk, keranjang belanja berbasis session, checkout transaksional, dan manajemen pesanan.

### Skema Database (5 Tabel)

```mermaid
erDiagram
    MENU_CATEGORIES ||--o{ MENUS : "berisi"
    USERS ||--o{ ORDERS : "membuat"
    ORDERS ||--o{ ORDER_ITEMS : "terdiri_dari"
    MENUS ||--o{ ORDER_ITEMS : "dipesan"

    USERS {
        int id PK
        string name
        string email
        string password
        string role
        string phone
        text address
    }
    MENU_CATEGORIES {
        int id PK
        string name
        string slug
        text description
    }
    MENUS {
        int id PK
        int category_id FK
        string name
        string slug
        int price
        int stock
        string image
        int is_available
    }
    ORDERS {
        int id PK
        string order_code
        int user_id FK
        int total_amount
        string status
        string order_type
        text notes
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int menu_id FK
        int quantity
        int price
        int subtotal
    }
```

### Fitur Utama & Pembagian Role

* **Halaman Publik & Etalase (Bootstrap 4):**
  * Beranda Coffee Shop (`/`), Etalase Menu dengan pencarian, filter kategori, paginasi, dan tombol tambah ke keranjang (`/etalase`), Detail Menu (`/menu/(:num)`), serta halaman **Keranjang Belanja** (`/keranjang`) dengan badge jumlah item live di navbar.
* **Panel Admin / Barista (`auth:admin`, SB Admin 2):**
  * Dashboard dengan 4 KPI card (Total Menu, Pesanan Masuk, Total Omzet, Jumlah Pelanggan) dan tabel pesanan terbaru.
  * CRUD **Kategori Menu** dan CRUD **Menu** (join kategori, paginasi, format Rupiah via `shop_helper.php`, upload foto menu ke `public/uploads/menus/`).
  * **Manajemen Pesanan:** melihat detail item pesanan serta memperbarui status (`pending` → `processing` → `completed` / `cancelled`).
* **Panel Customer / Pelanggan (`auth:customer`, SB Admin 2):**
  * **Checkout transaksional** (`/customer/checkout`): memvalidasi stok, membuat record `orders` & `order_items`, mengurangi stok menu otomatis, dan mengosongkan keranjang.
  * Dashboard pelanggan, riwayat pesanan, dan halaman detail item transaksi.

### Akun Demo Coffee Shop (`http://localhost:8083`)

| Role | Nama | Email | Password |
| --- | --- | --- | --- |
| `admin` | Admin Kopi Nusantara | `admin@kopinusantara.test` | `admin123` |
| `customer` | Dina Kusuma | `pelanggan@kopinusantara.test` | `pelanggan123` |

---

## 5. Cara Menjalankan Aplikasi

Setiap proyek berjalan pada port berbeda sehingga dapat dibuka satu per satu maupun bersamaan:

| Proyek | Port | Perintah PowerShell |
| --- | :-: | --- |
| **Latihan 1** (`latihan1-portal-artikel`) | `8081` | `cd latihan1-portal-artikel; php -d extension=intl -d extension=gd -S localhost:8081 -t public vendor\codeigniter4\framework\system\rewrite.php` |
| **Latihan 2A** (`latihan2-elibrary`) | `8082` | `cd latihan2-elibrary; php -d extension=intl -d extension=gd -S localhost:8082 -t public vendor\codeigniter4\framework\system\rewrite.php` |
| **Latihan 2B** (`latihan2-coffeeshop`) | `8083` | `cd latihan2-coffeeshop; php -d extension=intl -d extension=gd -S localhost:8083 -t public vendor\codeigniter4\framework\system\rewrite.php` |

Atau gunakan script launcher yang tersedia di folder root:
```powershell
powershell -ExecutionPolicy Bypass -File .\run-latihan1.ps1
powershell -ExecutionPolicy Bypass -File .\run-latihan2-elibrary.ps1
powershell -ExecutionPolicy Bypass -File .\run-latihan2-coffeeshop.ps1
```

> **Catatan Teknis PHP 8.5 & Windows:**
> 1. Flag `-d extension=intl -d extension=gd` digunakan karena ekstensi `intl` dan `gd` belum diaktifkan di `php.ini` global; jika sudah di-uncomment di `php.ini`, `php spark serve --port <PORT>` dapat langsung dipakai.
> 2. Filter `toolbar` (Kint Debug Toolbar) dinonaktifkan sementara pada `$required['after']` di `app/Config/Filters.php` untuk menghindari ketidakcocokan `Toolbar.php`/Kint pada PHP 8.5.
> 3. Session menggunakan subclass `FileHandler` aman-Windows (`SafeFileSessionHandler` / `SafeFileHandler`) untuk menghindari *false negative* `is_writable()` pada ACL NTFS Windows.

---

## 6. Hasil Pengujian & Verifikasi

Seluruh proyek telah melalui pengujian CLI (`migrate`, `migrate:status`, `db:seed`, `routes`) serta pengujian HTTP end-to-end (termasuk CSRF token, autentikasi multi-role, dan proteksi lintas role):

| Pengujian | Latihan 1 (`:8081`) | Latihan 2A E-Library (`:8082`) | Latihan 2B Coffee Shop (`:8083`) |
| --- | :-: | :-: | :-: |
| `spark migrate` & `migrate:status` | PASS (3 tabel) | PASS (4 tabel) | PASS (5 tabel) |
| `spark db:seed DatabaseSeeder` | PASS (2 user, 4 kategori, 8 artikel) | PASS (3 user, 4 kategori, 8 buku, 3 pinjaman) | PASS (2 user, 4 kategori, 8 menu, 2 pesanan) |
| `spark routes` | PASS (31 routes) | PASS (37 routes) | PASS (33 routes) |
| Halaman publik & aset PNG GD (`200 OK`) | PASS | PASS | PASS |
| Akses panel tanpa login (`302` → `/login`) | PASS | PASS | PASS |
| Login Admin + seluruh halaman CRUD (`200 OK`) | PASS | PASS | PASS |
| Login User/Member/Customer + fitur role (`200 OK`) | PASS | PASS | PASS |
| Guard lintas role (mis. non-admin ke `/admin/*`) | PASS (redirect) | PASS (redirect) | PASS (redirect) |

### Lampiran Tangkapan Layar _(Opsional — isi setelah mengambil screenshot)_

* **Latihan 1 — Beranda Portal Artikel & Dashboard SB Admin 2:** `<!-- ![Latihan 1](screenshots/latihan1.png) -->`

  <img width="2370" height="1980" alt="image" src="https://github.com/user-attachments/assets/10088b7d-17a0-4664-97ba-943f89f92d38" />

  <img width="3837" height="1752" alt="image" src="https://github.com/user-attachments/assets/cd00256a-2855-4cfb-970b-ecd5c89957e4" />


  <img width="3837" height="1836" alt="image" src="https://github.com/user-attachments/assets/da040743-1a9a-498b-ae1e-6b8845471dd6" />


* **Latihan 2A — Katalog E-Library & Manajemen Peminjaman:** `<!-- ![Latihan 2A](screenshots/latihan2a.png) -->`

  <img width="2349" height="1911" alt="image" src="https://github.com/user-attachments/assets/9ac8f3c8-5f03-4e54-8f53-90dbf3c516f7" />

  <img width="2385" height="1647" alt="image" src="https://github.com/user-attachments/assets/05feac02-ff31-4e22-9cab-8f9fb987696b" />

  <img width="3837" height="1440" alt="image" src="https://github.com/user-attachments/assets/444d4272-4d97-462c-a063-d04052dfdc3e" />

  <img width="3828" height="1272" alt="image" src="https://github.com/user-attachments/assets/c28c9faa-747c-478b-9751-72bdaad802a7" />

  <img width="3837" height="1101" alt="image" src="https://github.com/user-attachments/assets/7de83e4f-d4d4-4e64-994d-c037349c940f" />


* **Latihan 2B — Etalase Coffee Shop, Keranjang & Dashboard Pesanan:** `<!-- ![Latihan 2B](screenshots/latihan2b.png) -->`

  <img width="1797" height="1602" alt="image" src="https://github.com/user-attachments/assets/ad272342-4c42-4595-bec8-fda94b633f8e" />

  <img width="1725" height="1791" alt="image" src="https://github.com/user-attachments/assets/54820281-1647-496d-90e2-c653c9a9beb9" />

  <img width="2517" height="1500" alt="image" src="https://github.com/user-attachments/assets/f731a989-7eaf-45fb-a037-bc92a18e851c" />

---

