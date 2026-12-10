<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call('AdminSeeder');
        if (ENVIRONMENT !== 'production') {
            $this->call('DemoSeeder');
        }
    }
}