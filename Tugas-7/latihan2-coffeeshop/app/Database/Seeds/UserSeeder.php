<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now   = date('Y-m-d H:i:s');
        $users = [
            [
                'name'       => 'Admin Kopi Nusantara',
                'email'      => 'admin@kopinusantara.test',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'phone'      => '081234567890',
                'address'    => 'Jl. Kopi Arabika No. 12, Surabaya',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Dina Kusuma',
                'email'      => 'pelanggan@kopinusantara.test',
                'password'   => password_hash('pelanggan123', PASSWORD_DEFAULT),
                'role'       => 'customer',
                'phone'      => '085678901234',
                'address'    => 'Jl. Raya Darmo No. 45, Surabaya',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $builder = $this->db->table('users');
        foreach ($users as $user) {
            $exists = $builder->where('email', $user['email'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($user);
            }
        }
    }
}
