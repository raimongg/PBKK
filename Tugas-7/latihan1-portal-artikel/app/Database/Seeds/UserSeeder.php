<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $users = [
            [
                'name'       => 'Administrator Portal',
                'email'      => 'admin@portal.test',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'avatar'     => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Budi Mahasiswa',
                'email'      => 'user@portal.test',
                'password'   => password_hash('user123', PASSWORD_DEFAULT),
                'role'       => 'user',
                'avatar'     => null,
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
