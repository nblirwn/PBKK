<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $users = $this->db->table('users')->where('role', 'customer')->get()->getResultArray();

        $labels = ['Rumah', 'Kos'];
        $i      = 0;

        foreach ($users as $user) {
            $this->db->table('addresses')->insert([
                'user_id'     => $user['id'],
                'label'       => $labels[$i % 2],
                'receiver'    => $user['name'],
                'phone'       => '0812' . sprintf('%08d', 34560000 + $i),
                'address'     => 'Jl. Teknik Kimia No. ' . ($i + 5) . ', Keputih',
                'city'        => 'Surabaya',
                'postal_code' => '60111',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            $i++;
        }
    }
}
