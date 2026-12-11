# Laporan Tugas Pertemuan 11 — Sistem Autentikasi ShopEase dengan CodeIgniter 4

| Keterangan | Detail |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Topik** | Pertemuan 11 — Sistem Autentikasi ShopEase dengan CodeIgniter 4 |
| **Nama** | Raihan Rasyid Ramadhan |
| **NRP** | 5025241224 |
| **Kelas** | PBKK D |
| **Pertemuan** | 11 |
| **Environment** | PHP `8.5.13` · Composer · CodeIgniter `4.7.7` · MariaDB `11.4.14` (MySQLi) · SQLite3 (PHPUnit `10.5.67`) |
# Laporan Tugas Pertemuan 11 — Sistem Autentikasi ShopEase dengan CodeIgniter 4

---

## Daftar Isi

1. [Ringkasan Sistem Autentikasi ShopEase](#1-ringkasan-sistem-autentikasi-shopease)
2. [Arsitektur & Komponen Autentikasi](#2-arsitektur--komponen-autentikasi)
   - [2.1 Skema Tabel `users` & Keamanan Password](#21-skema-tabel-users--keamanan-password)
   - [2.2 Routing & Grup Filter (`Routes.php` & `Filters.php`)](#22-routing--grup-filter-routesphp--filtersphp)
   - [2.3 Layanan Autentikasi (`AuthService.php`)](#23-layanan-autentikasi-authservicephp)
   - [2.4 Middleware Filter (`GuestFilter`, `AuthFilter`, `RoleFilter`)](#24-middleware-filter-guestfilter-authfilter-rolefilter)
   - [2.5 Controller Autentikasi & Rate Limiting (`AuthController` & `ProfileController`)](#25-controller-autentikasi--rate-limiting-authcontroller--profilecontroller)
   - [2.6 Antarmuka Login, Register & Profil Keamanan Akun](#26-antarmuka-login-register--profil-keamanan-akun)
3. [Alur Autentikasi & RBAC (Diagram)](#3-alur-autentikasi--rbac-diagram)
4. [Akun Demo & Matriks Hak Akses 3 Role](#4-akun-demo--matriks-hak-akses-3-role)
5. [Hasil Pengujian & Verifikasi](#6-hasil-pengujian--verifikasi)


---

## 1. Ringkasan Sistem Autentikasi ShopEase

Pada Tugas Pertemuan 11 ini, sistem autentikasi aplikasi **ShopEase** dibangun secara **Custom Authentication murni di CodeIgniter 4.7.7** (tanpa ketergantungan package eksternal) dengan pemisahan layer **Controller -> Service -> Model -> Filter -> View**:

| No | Fitur Autentikasi | Implementasi di ShopEase |
| :-: | --- | --- |
| 1 | **Registrasi Customer** | Formulir `/register` dengan validasi email unik, password minimal 8 karakter, konfirmasi password, password strength meter, dan hashing `password_hash(..., PASSWORD_DEFAULT)`. |
| 2 | **Login Multi-Role + Throttling** | Formulir `/login` dengan verifikasi `password_verify()`, pesan error generik agar tidak membocorkan status email, regenerasi session ID (`session()->regenerate(true)`), `password_needs_rehash()`, serta *rate limiting* (maksimal 5 percobaan gagal per menit per IP+email melalui `Services::throttler()`). |
| 3 | **Logout Aman** | Rute `POST /logout` terlindungi CSRF, membersihkan seluruh kunci sesi autentikasi (`is_logged_in`, `user_id`, `user_role`, dll.) dan meregenerasi ID sesi. |
| 4 | **Filter Middleware (3 Filter)** | `GuestFilter` (mencegah user login membuka `/login` & `/register`), `AuthFilter` (memastikan user login & `is_active = 1`), dan `RoleFilter` (membatasi akses `customer`, `operator`, `admin` dengan respons HTTP `403 Forbidden`). |
| 5 | **Edit Profil & Ganti Password** | Halaman `/profile` untuk seluruh role (`customer`, `operator`, `admin`): mengubah nama, email (validasi unik kecuali diri sendiri), telepon dengan sinkronisasi sesi otomatis, serta mengganti password dengan verifikasi password lama & penolakan pemakaian ulang password yang sama. |
| 6 | **Proteksi CSRF & Session** | Filter `'csrf'` aktif global di `app/Config/Filters.php` dengan mode penyimpanan token berbasis session (`Config\Security::$csrfProtection = 'session'`). |

---

## 2. Arsitektur & Komponen Autentikasi

### 2.1 Skema Tabel `users` & Keamanan Password

Tabel `users` pada `db_shopease` (`app/Database/Migrations/2026-11-04-000001_CreateShopEaseTables.php`):

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `INT UNSIGNED` (PK, AI) | Identitas unik pengguna |
| `name` | `VARCHAR(120)` | Nama lengkap pengguna |
| `email` | `VARCHAR(150)` (UNIQUE) | Alamat email login (dinormalisasi huruf kecil) |
| `password_hash` | `VARCHAR(255)` | Hasil `password_hash($password, PASSWORD_DEFAULT)` (tidak pernah plaintext) |
| `role` | `VARCHAR(20)` | Peran pengguna: `customer`, `operator`, atau `admin` |
| `phone` | `VARCHAR(30)` (NULL) | Nomor telepon kontak |
| `is_active` | `TINYINT(1)` | `1` aktif, `0` nonaktif (langsung diblokir login & filter) |
| `created_at`, `updated_at` | `DATETIME` | Timestamp audit otomatis oleh `UserModel` |

### 2.2 Routing & Grup Filter (`Routes.php` & `Filters.php`)

Alias filter didaftarkan di `app/Config/Filters.php`:
```php
public array $aliases = [
    // ...
    'auth'  => \App\Filters\AuthFilter::class,
    'guest' => \App\Filters\GuestFilter::class,
    'role'  => \App\Filters\RoleFilter::class,
];
```

Pemetaan rute autentikasi dan profil pada `app/Config/Routes.php`:
```php
// Autentikasi (khusus tamu melalui GuestFilter)
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes) {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
});

// Logout & Profil Akun (seluruh pengguna yang sudah login: customer, operator, admin)
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::updateProfile');
    $routes->post('profile/password', 'ProfileController::updatePassword');
    $routes->get('payments/proof/(:num)', 'OrderController::paymentProof/$1');
});
```

### 2.3 Layanan Autentikasi (`AuthService.php`)

Seluruh logika kredensial, session, edit profil, dan ganti password dipusatkan di `app/Services/AuthService.php` agar controller tetap ringkas dan mudah diuji:

```php
public function changePassword(int $userId, string $currentPassword, string $newPassword): array
{
    $user = $this->users->find($userId);
    if ($user === null) {
        return ['ok' => false, 'error' => 'Pengguna tidak ditemukan.'];
    }

    if (! password_verify($currentPassword, (string) $user['password_hash'])) {
        return ['ok' => false, 'error' => 'Password saat ini tidak sesuai.'];
    }

    if (password_verify($newPassword, (string) $user['password_hash'])) {
        return ['ok' => false, 'error' => 'Password baru tidak boleh sama dengan password saat ini.'];
    }

    $this->users->update($userId, [
        'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
    ]);

    session()->regenerate(true);

    return ['ok' => true];
}
```

### 2.4 Middleware Filter (`GuestFilter`, `AuthFilter`, `RoleFilter`)

* **`app/Filters/GuestFilter.php`**: Jika `session('is_logged_in')` bernilai `true`, tamu yang membuka `/login` atau `/register` langsung dialihkan sesuai peran (`admin` -> `/admin`, `operator` -> `/admin/orders`, `customer` -> `/`).
* **`app/Filters/AuthFilter.php`**: Memastikan pengguna sudah login dan mengecek status `is_active === 1` di database. Jika belum login, menyimpan `intended_url` dan mengalihkan ke `/login`.
* **`app/Filters/RoleFilter.php`**: Memeriksa login, status aktif, dan kecocokan `session('user_role')` terhadap argumen role pada route (`role:customer`, `role:admin`, `role:admin,operator`). Akses lintas-role ditolak dengan HTTP **403 Forbidden**.

### 2.5 Controller Autentikasi & Rate Limiting (`AuthController` & `ProfileController`)

* **`AuthController::login()`** memanfaatkan `Config\Services::throttler()` untuk membatasi percobaan login gagal (maksimal 5 kali per menit per kombinasi IP + email):
```php
$throttler   = Services::throttler();
$throttleKey = 'login_' . md5($this->request->getIPAddress() . '|' . $email);
if ($throttler->check($throttleKey, 5, MINUTE) === false) {
    return redirect()->back()->withInput()->with(
        'error',
        'Terlalu banyak percobaan login. Silakan tunggu sekitar 1 menit lalu coba kembali.'
    );
}
```
* **`ProfileController`** menyediakan `index()` (`GET /profile`), `updateProfile()` (`POST /profile/update` dengan validasi `is_unique[users.email,id,{$userId}]`), dan `updatePassword()` (`POST /profile/password`). Layout otomatis menyesuaikan peran (`layouts/admin` untuk Admin/Operator dan `layouts/frontend` untuk Customer).

### 2.6 Antarmuka Login, Register & Profil Keamanan Akun

* `app/Views/auth/login.php`: Form email & password dengan daftar akun demo pengujian.
* `app/Views/auth/register.php`: Form registrasi customer dengan indikator kekuatan password real-time (`se-pw-meter` pada `shopease-ui.js`).
* `app/Views/auth/profile.php`: Panel dua kolom (**Informasi Profil** + ringkasan keamanan sesi di kiri, **Ganti Password** + indikator kekuatan password di kanan), mendukung mode Terang dan mode Gelap.

---

## 3. Alur Autentikasi & RBAC (Diagram)

```mermaid
flowchart TD
    Req([Request Masuk]) --> RouteType{"Jenis Rute?"}
    RouteType -- "Guest (/login, /register)" --> GF{"GuestFilter: Sudah login?"}
    GF -- Ya --> RedirectRole["Redirect ke Dashboard Role"]
    GF -- Tidak --> AuthCtrl["AuthController (CSRF + Validasi + Throttler)"]
    AuthCtrl --> AuthSvc["AuthService (password_verify / password_hash + session regenerate)"]
    AuthSvc --> RedirectRole

    RouteType -- "Auth (/profile, /logout)" --> AF{"AuthFilter: Login & is_active=1?"}
    AF -- Tidak --> ToLogin["Simpan intended_url -> Redirect /login"]
    AF -- Ya --> ProfCtrl["ProfileController / AuthController::logout"]

    RouteType -- "Role-Protected (/cart, /admin/*)" --> RF{"RoleFilter: Role sesuai izin?"}
    RF -- Belum Login --> ToLogin
    RF -- Role Salah --> E403["HTTP 403 Forbidden (error_403.php)"]
    RF -- Sesuai --> TargetCtrl["Controller Tujuan"]
```

---

## 4. Akun Demo & Matriks Hak Akses 3 Role

| Role | Email | Password | `/profile` | `/cart`, `/checkout`, `/orders` | `/admin/orders` | `/admin`, `/admin/products`, `/admin/users`, `/admin/reports` |
| --- | --- | --- | :-: | :-: | :-: | :-: |
| **Customer** | `budi@shopease.test` | `Customer123!` | Boleh | Boleh | `403` | `403` |
| **Customer 2** | `siti@shopease.test` | `Customer123!` | Boleh | Boleh (hanya order sendiri) | `403` | `403` |
| **Operator** | `operator@shopease.test` | `Operator123!` | Boleh | `403` | Boleh | `403` |
| **Administrator** | `admin@shopease.test` | `Admin123!` | Boleh | `403` | Boleh | Boleh |

---

## 5. Panduan Cara Testing & Pembuktian

### A. Skenario Pengujian Manual di Browser (`http://localhost:8081`)

Pengujian manual dilakukan langsung pada browser terhadap 5 skenario kunci keamanan autentikasi (No. 1, 3, 4, 5, dan 8), dilengkapi pengecekan hash password pada MariaDB CLI:

1. **(Uji 1) Proteksi Halaman Privat (`AuthFilter`)**: Membuka `http://localhost:8081/profile` dan `http://localhost:8081/admin` dalam kondisi belum login -> sistem otomatis mengalihkan ke `/login` disertai pesan peringatan *"Silakan login terlebih dahulu..."*.
2. **(Uji 3) Pesan Error Generik & Rate Limiting Login (Anti Brute-Force)**: Melakukan percobaan login dengan password salah -> tampil pesan generik *"Email atau password tidak valid."* tanpa membocorkan apakah email terdaftar. Percobaan gagal berulang hingga percobaan ke-6 dalam 1 menit pada email yang sama langsung diblokir oleh `Services::throttler()` dengan pesan *"Terlalu banyak percobaan login. Silakan tunggu sekitar 1 menit lalu coba kembali."*.
3. **(Uji 4) Proteksi Halaman Tamu (`GuestFilter`)**: Setelah berhasil login sebagai Customer (`budi@shopease.test`), membuka langsung URL `http://localhost:8081/login` -> `GuestFilter` otomatis mengembalikan pengguna ke Beranda (`/`).
4. **(Uji 5) Otorisasi Lintas-Role / RBAC (`RoleFilter` — `403 Forbidden`)**: Saat login sebagai Customer, mengakses `http://localhost:8081/admin` ditolak dengan halaman **ERROR 403 Akses Ditolak**. Saat login sebagai Operator (`operator@shopease.test`), `/admin/orders` dapat dibuka normal, sedangkan akses ke `/admin/products` dan `/admin/users` ditolak dengan **403 Forbidden**.
5. **(Uji 8) Blokir Akun Nonaktif**: Administrator menonaktifkan akun melalui `/admin/users` -> percobaan login ulang menggunakan akun tersebut langsung ditolak dengan pesan *"Akun Anda sedang dinonaktifkan. Hubungi administrator."*.

---

## 5. Hasil Pengujian & Verifikasi

### Ringkasan Hasil Pengujian Manual (Skenario Uji 1, 3, 4, 5, 8 & Database)

| Kode Uji | Skenario Pengujian Manual | Langkah & Bukti Pengamatan | Status |
| :-: | --- | --- | :-: |
| **Uji 1** | Proteksi Halaman Privat (`AuthFilter`) | Akses `/profile` & `/admin` saat belum login -> otomatis redirect `302` ke `/login` dengan pesan peringatan | **PASS** |
| **Uji 3** | Error Generik & Rate Limiting Login | Password salah menampilkan pesan generik; gagal login ke-6 dalam 1 menit diblokir `Throttler` | **PASS** |
| **Uji 4** | Proteksi `GuestFilter` | Pengguna yang sudah login membuka `/login` -> otomatis redirect ke halaman utama sesuai role (`/`) | **PASS** |
| **Uji 5** | RBAC Lintas-Role (`403 Forbidden`) | Customer akses `/admin` -> `403`; Operator akses `/admin/orders` -> `200`, akses `/admin/products` & `/admin/users` -> `403` | **PASS** |
| **Uji 8** | Blokir Akun Nonaktif (`is_active = 0`) | Akun yang dinonaktifkan Admin melalui `/admin/users` ditolak saat mencoba login kembali | **PASS** |

> **Catatan:** Fitur registrasi customer, edit profil + sinkronisasi session, dan ganti password (verifikasi password lama) juga teruji otomatis secara lengkap pada suite PHPUnit di bawah ini.

### Output Automated Test Khusus Autentikasi & RBAC (`PHPUnit 10.5.67`)

```text
Authentication System (Tests\Feature\AuthenticationSystem)
 ✔ Guest filter redirects authenticated users away from login and register
 ✔ Login redirects each role to correct destination
 ✔ Inactive user cannot log in
 ✔ Unauthenticated guest cannot access profile
 ✔ All authenticated roles can access profile page
 ✔ Update profile persists changes and syncs session
 ✔ Update profile rejects duplicate email belonging to another user
 ✔ Change password succeeds and updates hash
 ✔ Change password rejects wrong current password and same password
 ✔ Login throttling blocks excessive failed attempts

Security And Rbac (Tests\Feature\SecurityAndRbac)
 ✔ Inactive product does not appear in catalog and returns 404
 ✔ Login failure uses generic error message
 ✔ Guest cannot access private customer or admin pages
 ✔ Customer is forbidden from admin endpoints
 ✔ Operator can access orders but is forbidden from admin only routes
 ✔ Customer cannot view another customers order
 ✔ Admin can access dashboard products and reports
 ✔ Customer registration stores hashed password
```

Total keseluruhan suite ShopEase: **OK (30 tests, 153 assertions)**.

### Lampiran Tangkapan Layar Halaman Web & CLI (Pertemuan 11)

> **Panduan menaruh screenshot:** Simpan gambar tangkapan layar ke folder `screenshots/` sesuai nama file di bawah (atau langsung *drag & drop* di GitHub editor).

1. **Uji 1 — Proteksi Halaman Privat (`AuthFilter`: akses `/profile` / `/admin` tanpa login redirect ke `/login`)**
<img width="1600" height="833" alt="image" src="https://github.com/user-attachments/assets/37719dd0-90b2-48bd-a63e-18c4d6553bd2" />


2. **Uji 3 — Login Gagal (Pesan Error Generik) & Rate Limiting (Blokir Percobaan ke-6)**
<img width="1600" height="885" alt="image" src="https://github.com/user-attachments/assets/9e0d89a4-3763-48e9-b191-c9651c7eb17d" />


3. **Uji 4 — Proteksi `GuestFilter` (Pengguna Login Akses `/login` Dialihkan Kembali ke Beranda)**
<img width="1600" height="828" alt="image" src="https://github.com/user-attachments/assets/58cdb5ef-86af-4950-8405-9d1539b88033" />


4. **Uji 5 — Proteksi RBAC Lintas-Role (`403 Forbidden`: Customer ke `/admin` & Operator ke `/admin/products`)**
<img width="1600" height="885" alt="image" src="https://github.com/user-attachments/assets/1000d0f0-4517-46e5-888b-50cff3e8c43b" />


5. **Uji 8 — Blokir Akun Nonaktif (Nonaktifkan User di `/admin/users` & Penolakan Login)**
<img width="3837" height="2103" alt="image" src="https://github.com/user-attachments/assets/458caab9-f7ef-496c-b406-201faf3c93cb" />


---
