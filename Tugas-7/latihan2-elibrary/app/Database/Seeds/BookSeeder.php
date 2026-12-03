<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $catRows = $this->db->table('book_categories')->get()->getResultArray();
        $catMap  = [];
        foreach ($catRows as $row) {
            $catMap[$row['slug']] = (int) $row['id'];
        }

        $books = [
            [
                'category_id' => $catMap['pemrograman'] ?? 1,
                'code'        => 'BK-PRG-001',
                'title'       => 'Pemrograman Web Modern dengan CodeIgniter 4',
                'author'      => 'Budi Raharjo',
                'publisher'   => 'Informatika Bandung',
                'year'        => 2024,
                'stock'       => 5,
                'synopsis'    => 'Panduan komprehensif membangun aplikasi web profesional berbasis MVC menggunakan CodeIgniter 4, lengkap dengan autentikasi, migrasi, query builder, dan keamanan CSRF.',
                'cover'       => 'book-1.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $catMap['pemrograman'] ?? 1,
                'code'        => 'BK-PRG-002',
                'title'       => 'Clean Code & Arsitektur Perangkat Lunak',
                'author'      => 'Rizal Wahyudi',
                'publisher'   => 'Andi Publisher',
                'year'        => 2023,
                'stock'       => 4,
                'synopsis'    => 'Membahas prinsip penulisan kode yang bersih, terstruktur, mudah dipelihara, serta pola desain (design patterns) yang sering digunakan di industri perangkat lunak.',
                'cover'       => 'book-2.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $catMap['basis-data'] ?? 2,
                'code'        => 'BK-DB-001',
                'title'       => 'Sistem Basis Data Relasional & Optimasi SQL',
                'author'      => 'Fathansyah',
                'publisher'   => 'Informatika Bandung',
                'year'        => 2023,
                'stock'       => 6,
                'synopsis'    => 'Mengulas konsep Entity-Relationship Diagram (ERD), normalisasi tabel, transaksi ACID, indexing, dan teknik penyetelan performa query SQL pada aplikasi skala besar.',
                'cover'       => 'book-3.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $catMap['basis-data'] ?? 2,
                'code'        => 'BK-DB-002',
                'title'       => 'Praktikum MySQL & SQLite untuk Mahasiswa TI',
                'author'      => 'Nadia Kusuma',
                'publisher'   => 'Deepublish',
                'year'        => 2025,
                'stock'       => 3,
                'synopsis'    => 'Buku praktikum langkah demi langkah merancang basis data menggunakan MySQL dan SQLite, mencakup stored procedure, trigger, view, dan backup otomatis.',
                'cover'       => 'book-4.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $catMap['jaringan-komputer'] ?? 3,
                'code'        => 'BK-NET-001',
                'title'       => 'Jaringan Komputer & Protokol TCP/IP',
                'author'      => 'Iwan Sofana',
                'publisher'   => 'Informatika Bandung',
                'year'        => 2022,
                'stock'       => 4,
                'synopsis'    => 'Referensi lengkap mengenai arsitektur OSI Layer, subnetting IPv4/IPv6, routing dinamis, switching VLAN, hingga troubleshooting jaringan kampus dan perusahaan.',
                'cover'       => 'book-1.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $catMap['jaringan-komputer'] ?? 3,
                'code'        => 'BK-NET-002',
                'title'       => 'Keamanan Siber & Administrasi Server Linux',
                'author'      => 'Hendra Wijaya',
                'publisher'   => 'Elex Media Komputindo',
                'year'        => 2024,
                'stock'       => 2,
                'synopsis'    => 'Panduan praktis hardening server Linux, konfigurasi firewall, enkripsi TLS/SSL, audit log, dan mitigasi serangan umum pada infrastruktur web modern.',
                'cover'       => 'book-2.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $catMap['fiksi-sastra'] ?? 4,
                'code'        => 'BK-FIK-001',
                'title'       => 'Laskar Pelangi',
                'author'      => 'Andrea Hirata',
                'publisher'   => 'Bentang Pustaka',
                'year'        => 2005,
                'stock'       => 5,
                'synopsis'    => 'Kisah inspiratif perjuangan sepuluh anak Belitung dalam menggapai mimpi pendidikan di tengah keterbatasan, penuh persahabatan, keteguhan hati, dan harapan.',
                'cover'       => 'book-3.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'category_id' => $catMap['fiksi-sastra'] ?? 4,
                'code'        => 'BK-FIK-002',
                'title'       => 'Bumi Manusia',
                'author'      => 'Pramoedya Ananta Toer',
                'publisher'   => 'Lentera Dipantara',
                'year'        => 1980,
                'stock'       => 3,
                'synopsis'    => 'Roman sejarah klasik Indonesia yang menyoroti perjalanan intelektual Minke dan perjuangan martabat kemanusiaan di era kolonial Hindia Belanda.',
                'cover'       => 'book-4.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $builder = $this->db->table('books');
        foreach ($books as $book) {
            $exists = $builder->where('code', $book['code'])->get()->getRowArray();
            if (! $exists) {
                $builder->insert($book);
            }
        }
    }
}
