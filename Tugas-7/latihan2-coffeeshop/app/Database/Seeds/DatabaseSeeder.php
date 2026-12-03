<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder');
        $this->call('MenuCategorySeeder');
        $this->call('MenuSeeder');
        $this->call('OrderSeeder');
    }
}
