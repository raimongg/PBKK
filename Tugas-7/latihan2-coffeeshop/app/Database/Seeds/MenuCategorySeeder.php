<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuCategorySeeder extends Seeder
{
    public function run()
    {
        $now        = date('Y-m-d H:i:s');
        $categories = [
            [
                'name'        => 'Espresso Based',
                'slug'        => 'espresso-based',
                'description' => 'Racikan kopi berbasis espresso pilihan dengan susu segar dan sirup autentik Nusantara.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Manual Brew',
                'slug'        => 'manual-brew',
                'description' => 'Seduhan manual single-origin dari biji kopi terbaik dataran tinggi Indonesia.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Non-Coffee',
                'slug'        => 'non-coffee',
                'description' => 'Minuman premium bebas kopi mulai dari matcha Jepang hingga cokelat artisan.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Pastry & Bakery',
                'slug'        => 'pastry-bakery',
                'description' => 'Kudapan hangat yang dipanggang setiap pagi sebagai pendamping sempurna kopi Anda.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $builder = $this->db->table('menu_categories');
        foreach ($categories as $category) {
            $exists = $builder->where('slug', $category['slug'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($category);
            }
        }
    }
}
