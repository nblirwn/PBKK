<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'elektronik',   'name' => 'Elektronik',   'icon' => 'headphones'],
            ['slug' => 'fashion',      'name' => 'Fashion',      'icon' => 'bag'],
            ['slug' => 'rumah-tangga', 'name' => 'Rumah Tangga', 'icon' => 'house-door'],
            ['slug' => 'kecantikan',   'name' => 'Kecantikan',   'icon' => 'heart'],
            ['slug' => 'olahraga',     'name' => 'Olahraga',     'icon' => 'bicycle'],
            ['slug' => 'buku',         'name' => 'Buku',         'icon' => 'journal-bookmark'],
        ];

        foreach ($categories as $category) {
            $this->db->table('categories')->insert($category + ['created_at' => date('Y-m-d H:i:s')]);
        }
    }
}
