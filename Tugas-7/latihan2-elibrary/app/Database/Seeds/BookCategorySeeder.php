<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookCategorySeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $categories = [
            [
                'name'        => 'Pemrograman',
                'slug'        => 'pemrograman',
                'description' => 'Koleksi buku pengembangan perangkat lunak, framework web, algoritma, dan rekayasa kode modern.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Basis Data',
                'slug'        => 'basis-data',
                'description' => 'Referensi perancangan database relasional, SQL tingkat lanjut, optimasi query, dan manajemen data.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Jaringan Komputer',
                'slug'        => 'jaringan-komputer',
                'description' => 'Panduan arsitektur jaringan, protokol TCP/IP, administrasi server, serta keamanan siber.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Fiksi & Sastra',
                'slug'        => 'fiksi-sastra',
                'description' => 'Karya sastra Indonesia dan novel inspiratif pilihan untuk memperkaya wawasan literasi.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $builder = $this->db->table('book_categories');
        foreach ($categories as $cat) {
            $exists = $builder->where('slug', $cat['slug'])->get()->getRowArray();
            if (! $exists) {
                $builder->insert($cat);
            }
        }
    }
}
