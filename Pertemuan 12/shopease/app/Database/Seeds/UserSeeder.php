<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            
            ['name' => 'Admin ShopEase',    'email' => 'admin@shopease.test',    'password' => 'Admin123!',    'role' => 'admin'],
            ['name' => 'Operator Toko',     'email' => 'operator@shopease.test', 'password' => 'Operator123!', 'role' => 'operator'],
            ['name' => 'Nabil Customer',    'email' => 'customer1@shopease.test','password' => 'Customer123!', 'role' => 'customer'],
            ['name' => 'Rina Customer',     'email' => 'customer2@shopease.test','password' => 'Customer123!', 'role' => 'customer'],
        ];

        foreach ($users as $user) {
            $this->db->table('users')->insert([
                'name'       => $user['name'],
                'email'      => $user['email'],
                'password'   => password_hash($user['password'], PASSWORD_BCRYPT),
                'role'       => $user['role'],
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
