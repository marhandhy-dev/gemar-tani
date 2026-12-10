<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = (string) env('ADMIN_PASSWORD', '');
        if ($password === '') {
            throw new \RuntimeException('Isi ADMIN_PASSWORD di .env sebelum menjalankan seeder admin.');
        }

        $users = model(UserModel::class);
        if ($users->findByPhone('081100000001')) {
            return; // admin sudah ada
        }

        $users->insert([
            'name'                 => 'Pak Harto (Admin)',
            'phone'                => '081100000001',
            'password'             => $password,
            'role'                 => 'admin',
            'village_block'        => 'Dusun Krajan',
            'is_verified'          => 1,
            'is_active'            => 1,
            'must_change_password' => 1,
        ]);
    }
}