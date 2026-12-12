# Laporan Tugas Pertemuan 13: Instalasi Laravel dan Project Hello World Sederhana (Routing, Controller, dan View)

| Keterangan | Detail |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Topik** | Pertemuan 13: Instalasi Laravel dan Project Hello World Sederhana (Latihan Routing, Controller, dan View) |
| **Nama** | Raihan Rasyid Ramadhan |
| **NRP** | 5025241224 |
| **Kelas** | PBKK D |
| **Pertemuan** | 13 |
| **Lokasi Proyek** | `C:\Users\Asus Zenbook\Laravel` |
| **Environment** | PHP `8.5.13` · Composer `2.11.3` · Laravel `13.46.0` · SQLite · PHPUnit `12.5.48` |

---

## Daftar Isi

1. [Ringkasan Tugas](#1-ringkasan-tugas)
2. [Alat yang Digunakan](#2-alat-yang-digunakan)
3. [Cara Menjalankan Proyek](#3-cara-menjalankan-proyek)
4. [Rancangan Halaman](#4-rancangan-halaman)
5. [Implementasi Routing, Controller, dan View](#5-implementasi-routing-controller-dan-view)
   - [5.1 Membuat Routing (`routes/web.php`)](#51-membuat-routing-routeswebphp)
   - [5.2 Membuat Controller (`app/Http/Controllers/HelloController.php`)](#52-membuat-controller-apphttpcontrollershellocontrollerphp)
   - [5.3 Membuat View Blade (`resources/views/`)](#53-membuat-view-blade-resourcesviews)
6. [Hasil Verifikasi dan Pengujian](#6-hasil-verifikasi-dan-pengujian)

---

## 1. Ringkasan Tugas

Pada Tugas Pertemuan 13 ini dilakukan instalasi framework **Laravel 13** menggunakan Composer serta pembuatan proyek **Hello World sederhana** untuk mempraktikkan alur dasar arsitektur **MVC (Model-View-Controller)** di Laravel, khususnya pada bagian **Routing**, **Controller**, dan **Blade View**.

---

## 2. Alat yang Digunakan

| Alat / Komponen | Versi | Fungsi |
| --- | --- | --- |
| **PHP** | `8.5.13` | Runtime bahasa pemrograman server-side untuk menjalankan Laravel |
| **Composer** | `2.11.3` | Dependency manager untuk membuat proyek Laravel dan mengelola paket PHP |
| **Laravel Framework** | `13.46.0` | Kerangka kerja PHP berbasis MVC |
| **Laravel Artisan CLI** | `13.46.0` | Tool command-line untuk `serve`, `route:list`, `key:generate`, `migrate`, dan `test` |
| **SQLite** | Bawaan PHP | Database ringan bawaan untuk tabel `sessions`, `cache`, dan `jobs` Laravel |
| **PHPUnit** | `12.5.48` | Pengujian otomatis (*feature test*) untuk memverifikasi respons rute dan view |
| **Browser** | WebView / Chrome | Membuka aplikasi di `http://127.0.0.1:8000` dan memeriksa tampilan |

---

## 3. Cara Menjalankan Proyek

### 3.1 Instalasi Proyek Baru (Referensi Pembuatan Awal)

Proyek dibuat menggunakan Composer dengan perintah:

```powershell
composer create-project laravel/laravel Laravel
```

Setelah proyek terpasang, masuk ke direktori `C:\Users\Asus Zenbook\Laravel` dan pastikan konfigurasi awal siap:

```powershell
cd "C:\Users\Asus Zenbook\Laravel"
php artisan key:generate
php artisan migrate
```

### 3.2 Menjalankan Development Server

Jalankan server lokal Laravel menggunakan Artisan CLI:

```powershell
cd "C:\Users\Asus Zenbook\Laravel"
php artisan serve --host=127.0.0.1 --port=8000
```

Buka browser dan akses alamat berikut:

- `http://127.0.0.1:8000/` (Halaman Hello World utama)
- `http://127.0.0.1:8000/about` (Halaman Tentang dan informasi lingkungan)
- `http://127.0.0.1:8000/sapa` atau `http://127.0.0.1:8000/sapa/Dunia` (Halaman sapaan dinamis)
- `http://127.0.0.1:8000/hello-text` (Respons teks langsung dari Route Closure)

### 3.3 Memeriksa Daftar Rute dan Menjalankan Test

```powershell
php artisan route:list
php artisan test
```

---

## 4. Rancangan Halaman

Aplikasi dirancang dengan gaya catatan belajar / dokumentasi yang bersih menggunakan satu layout induk (`resources/views/layouts/app.blade.php`) dan stylesheet (`public/css/app.css`).

```mermaid
flowchart LR
    U[Browser Request] --> R["routes/web.php"]
    R -->|"/, /about, /sapa/{nama?}"| C["HelloController"]
    R -->|"/hello-text"| T["Route Closure (Plain Text)"]
    C -->|"index()"| V1["views/hello.blade.php"]
    C -->|"about()"| V2["views/about.blade.php"]
    C -->|"greet()"| V3["views/greet.blade.php"]
    V1 --> L["views/layouts/app.blade.php"]
    V2 --> L
    V3 --> L
```

### Pemetaan Rancangan Halaman

| Rute (URL) | Nama Rute | Tujuan Controller / Closure | File View | Konten Utama Halaman |
| --- | --- | --- | --- | --- |
| `GET /` | `home` | `HelloController@index` | `resources/views/hello.blade.php` | Judul `Hello, World!`, penjelasan rute aktif, serta tabel daftar seluruh rute latihan yang bisa diklik langsung. |
| `GET /about` | `about` | `HelloController@about` | `resources/views/about.blade.php` | Menampilkan data array (`$appInfo` dan `$konsep`) yang dikirim dari controller ke Blade view. |
| `GET /sapa/{nama?}` | `greet` | `HelloController@greet` | `resources/views/greet.blade.php` | Menampilkan sapaan `Halo, {nama}!` dengan parameter URL opsional, form input `GET`, pesan validasi saat input kosong, dan tautan contoh. |
| `GET /hello-text` | `hello.text` | Route Closure | Tanpa view (`text/plain`) | Mengembalikan teks langsung dari route closure sebagai pembanding antara route tanpa view dan route dengan Blade view. |

---

## 5. Implementasi Routing, Controller, dan View

### 5.1 Membuat Routing (`routes/web.php`)

Seluruh rute web didaftarkan di `routes/web.php`. Tiga rute utama dihubungkan ke `HelloController`, sedangkan `/hello-text` menggunakan closure untuk mempraktikkan respons teks langsung.

```php
<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

// 1. Rute utama: diarahkan ke HelloController@index -> view('hello')
Route::get('/', [HelloController::class, 'index'])->name('home');

// 2. Rute tentang: diarahkan ke HelloController@about -> view('about')
Route::get('/about', [HelloController::class, 'about'])->name('about');

// 3. Rute berparameter opsional & query string: diarahkan ke HelloController@greet -> view('greet')
Route::get('/sapa/{nama?}', [HelloController::class, 'greet'])->name('greet');

// 4. Rute teks langsung menggunakan Route Closure tanpa Controller dan tanpa View
Route::get('/hello-text', function () {
    return response('Hello World langsung dari Route Closure (tanpa file View).', 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('hello.text');
```

### 5.2 Membuat Controller (`app/Http/Controllers/HelloController.php`)

Controller `HelloController` menangani logika setiap rute dan mengembalikan view Blade beserta data yang dibutuhkan:

- `index()`: mengembalikan view `hello`.
- `about()`: menyiapkan array `$appInfo` dan `$konsep` lalu mengirimkannya ke view `about`.
- `greet(Request $request, ?string $nama = null)`: mengambil parameter URL `{nama?}` atau query `?nama=...`, membersihkan spasi dengan `trim()`, dan menetapkan nilai bawaan `Mahasiswa` jika kosong.

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HelloController extends Controller
{
    public function index(): View
    {
        return view('hello');
    }

    public function about(): View
    {
        $appInfo = [
            'Framework' => 'Laravel ' . app()->version(),
            'Versi PHP' => PHP_VERSION,
            'Lingkungan' => app()->environment(),
            'File Rute' => 'routes/web.php',
            'Controller' => 'App\Http\Controllers\HelloController',
        ];

        $konsep = [
            [
                'judul' => 'Basic Routing',
                'keterangan' => 'Mendefinisikan URL dengan Route::get() dan named route.',
            ],
            [
                'judul' => 'Controller Action',
                'keterangan' => 'Mengarahkan rute ke method index(), about(), dan greet() pada HelloController.',
            ],
            [
                'judul' => 'Blade Layouting',
                'keterangan' => 'Menggunakan @extends, @section, dan @yield pada layouts/app.blade.php.',
            ],
            [
                'judul' => 'Passing Data & Parameter',
                'keterangan' => 'Mengirim array ke view serta membaca parameter /sapa/{nama?} atau query ?nama=...',
            ],
        ];

        return view('about', [
            'appInfo' => $appInfo,
            'konsep' => $konsep,
        ]);
    }

    public function greet(Request $request, ?string $nama = null): View
    {
        $queryNama = $request->query('nama');
        $sumberNama = $nama ?? $queryNama;
        $trimmed = is_string($sumberNama) ? trim($sumberNama) : '';

        $pesanKosong = $request->has('nama') && $trimmed === '';
        $namaTampil = $trimmed !== '' ? $trimmed : 'Mahasiswa';

        return view('greet', [
            'nama' => $namaTampil,
            'inputNama' => $trimmed,
            'pesanKosong' => $pesanKosong,
        ]);
    }
}
```

### 5.3 Membuat View Blade (`resources/views/`)

1. **Layout Utama (`resources/views/layouts/app.blade.php`)**
   Menyediakan struktur HTML semantik (`<header>`, `<nav>`, `<main>`, `<footer>`), slot `@yield('title')` dan `@yield('content')`, serta status aktif menu menggunakan `request()->routeIs(...)`.

2. **View Hello World (`resources/views/hello.blade.php`)**
   Mewarisi layout utama dengan `@extends('layouts.app')` dan menampilkan heading `Hello, World!` bersama tabel tautan seluruh rute latihan.

3. **View Tentang (`resources/views/about.blade.php`)**
   Menampilkan variabel `$appInfo` dan `$konsep` menggunakan directive Blade `@foreach` dan kondisi `@if`.

4. **View Sapaan (`resources/views/greet.blade.php`)**
   Menampilkan variabel `{{ $nama }}`, menyediakan form `GET` ke `route('greet')`, menampilkan pemberitahuan jika input dikosongkan (`@if ($pesanKosong)`), serta tautan cepat `/sapa/Dunia`, `/sapa/Laravel`, dan `/sapa/Mahasiswa`.

5. **Stylesheet (`public/css/app.css`)**
   Menata tipografi, palet warna terang (`#fafaf8` dan `#ffffff` dengan aksen `#b91c1c`), indikator fokus keyboard, serta tata letak responsif.

---

## 6. Hasil Verifikasi dan Pengujian

1. **Daftar Rute (`php artisan route:list`)**
   - `GET|HEAD /` -> `home` (`HelloController@index`)
   - `GET|HEAD about` -> `about` (`HelloController@about`)
   - `GET|HEAD hello-text` -> `hello.text` (`routes/web.php:16`)
   - `GET|HEAD sapa/{nama?}` -> `greet` (`HelloController@greet`)
<img width="1434" height="234" alt="image" src="https://github.com/user-attachments/assets/21ce0613-9a96-43ef-a4b0-6815fe1f5af0" />
<img width="1600" height="604" alt="image" src="https://github.com/user-attachments/assets/fb24dbda-4584-46ee-8891-8547f6666f2c" />

