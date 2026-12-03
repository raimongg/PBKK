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
                'name'        => 'Pustakawan Utama',
                'email'       => 'admin@elibrary.test',
                'password'    => password_hash('admin123', PASSWORD_DEFAULT),
                'role'        => 'admin',
                'member_code' => 'ADM-2026-001',
                'phone'       => '081234560001',
                'photo'       => 'avatar-admin.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Siti Rahma',
                'email'       => 'anggota@elibrary.test',
                'password'    => password_hash('anggota123', PASSWORD_DEFAULT),
                'role'        => 'member',
                'member_code' => 'LIB-2026-001',
                'phone'       => '081234560002',
                'photo'       => 'avatar-member1.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Andi Pratama',
                'email'       => 'andi@elibrary.test',
                'password'    => password_hash('anggota123', PASSWORD_DEFAULT),
                'role'        => 'member',
                'member_code' => 'LIB-2026-002',
                'phone'       => '081234560003',
                'photo'       => 'avatar-member2.png',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $builder = $this->db->table('users');
        foreach ($users as $user) {
            $exists = $builder->where('email', $user['email'])->get()->getRowArray();
            if (! $exists) {
                $builder->insert($user);
            }
        }
    }
}
