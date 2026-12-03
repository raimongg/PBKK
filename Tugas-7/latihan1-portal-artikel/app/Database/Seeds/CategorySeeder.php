<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $categories = [
            [
                'name'        => 'Teknologi',
                'slug'        => 'teknologi',
                'description' => 'Berita terkini seputar inovasi teknologi, riset AI, dan pengembangan perangkat lunak di lingkungan kampus.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Akademik',
                'slug'        => 'akademik',
                'description' => 'Informasi perkuliahan, beasiswa, seminar ilmiah, serta agenda kalender akademik mahasiswa.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Kemahasiswaan',
                'slug'        => 'kemahasiswaan',
                'description' => 'Liputan kegiatan UKM, organisasi mahasiswa, kompetisi nasional, dan prestasi civitas akademika.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Tutorial CI4',
                'slug'        => 'tutorial-ci4',
                'description' => 'Panduan praktis pemrograman web modern menggunakan CodeIgniter 4 untuk mata kuliah PBKK.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $builder = $this->db->table('categories');

        foreach ($categories as $category) {
            $exists = $builder->where('slug', $category['slug'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($category);
            }
        }
    }
}
