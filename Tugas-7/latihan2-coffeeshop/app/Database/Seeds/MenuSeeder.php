<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $categoryRows = $this->db->table('menu_categories')->get()->getResultArray();
        $catMap       = [];
        foreach ($categoryRows as $row) {
            $catMap[$row['slug']] = (int) $row['id'];
        }

        $menus = [
            [
                'category_id'  => $catMap['espresso-based'] ?? 1,
                'name'         => 'Kopi Susu Gula Aren',
                'slug'         => 'kopi-susu-gula-aren',
                'price'        => 24000,
                'stock'        => 35,
                'description'  => 'Perpaduan espresso house-blend Nusantara, susu segar creamy, dan gula aren organik asli Sukabumi dengan aroma karamel alami.',
                'image'        => 'menu-1.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['espresso-based'] ?? 1,
                'name'         => 'Caramel Macchiato',
                'slug'         => 'caramel-macchiato',
                'price'        => 29000,
                'stock'        => 28,
                'description'  => 'Double shot espresso lembut dengan steamed milk, sirup vanila, dan drizzle saus karamel buatan sendiri.',
                'image'        => 'menu-1.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['manual-brew'] ?? 2,
                'name'         => 'V60 Arabika Gayo',
                'slug'         => 'v60-arabika-gayo',
                'price'        => 32000,
                'stock'        => 20,
                'description'  => 'Single-origin Arabika Aceh Gayo diseduh dengan metode pour-over V60. Notes citrus segar, rempah lembut, dan aftertaste manis.',
                'image'        => 'menu-2.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['manual-brew'] ?? 2,
                'name'         => 'Japanese Iced Coffee',
                'slug'         => 'japanese-iced-coffee',
                'price'        => 30000,
                'stock'        => 22,
                'description'  => 'Seduhan pour-over langsung di atas es kristal menggunakan biji Arabika Toraja untuk menjaga kesegaran aroma floral dan buah.',
                'image'        => 'menu-2.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['non-coffee'] ?? 3,
                'name'         => 'Matcha Latte Premium',
                'slug'         => 'matcha-latte-premium',
                'price'        => 28000,
                'stock'        => 25,
                'description'  => 'Bubuk ceremonial matcha Uji Jepang yang dikocok halus bersama susu segar, menghadirkan rasa umami dan manis seimbang.',
                'image'        => 'menu-3.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['non-coffee'] ?? 3,
                'name'         => 'Chocolate Hazelnut',
                'slug'         => 'chocolate-hazelnut',
                'price'        => 27000,
                'stock'        => 24,
                'description'  => 'Dark chocolate single-origin Flores yang kaya rasa berpadu dengan sirup hazelnut panggang dan microfoam susu lembut.',
                'image'        => 'menu-3.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['pastry-bakery'] ?? 4,
                'name'         => 'Butter Croissant',
                'slug'         => 'butter-croissant',
                'price'        => 22000,
                'stock'        => 18,
                'description'  => 'Croissant berlapis renyah di luar dan lembut di dalam menggunakan mentega Prancis pilihan, dipanggang hangat setiap pagi.',
                'image'        => 'menu-4.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['pastry-bakery'] ?? 4,
                'name'         => 'Cinnamon Roll',
                'slug'         => 'cinnamon-roll',
                'price'        => 25000,
                'stock'        => 15,
                'description'  => 'Roti gulung lembut beraroma kayu manis Ceylon dan gula palem dengan lapisan cream cheese glaze yang lumer.',
                'image'        => 'menu-4.png',
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        $builder = $this->db->table('menus');
        foreach ($menus as $menu) {
            $exists = $builder->where('slug', $menu['slug'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($menu);
            }
        }
    }
}
