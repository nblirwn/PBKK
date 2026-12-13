<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        helper('url');
        $now = date('Y-m-d H:i:s');

        $users = [
            ['name' => 'Pengelola Utama', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
            ['name' => 'Penyewa Demo', 'username' => 'demo', 'password' => 'demo123', 'role' => 'member'],
        ];

        foreach (range(1, 6) as $i) {
            $users[] = [
                'name'     => 'Mahasiswa ' . $i,
                'username' => 'member' . $i,
                'password' => 'member123',
                'role'     => 'member',
            ];
        }

        foreach ($users as &$user) {
            $user['password']   = password_hash($user['password'], PASSWORD_DEFAULT);
            $user['created_at'] = $now;
            $user['updated_at'] = $now;
        }
        unset($user);

        $this->db->table('users')->insertBatch($users);

        $categoryNames = ['Futsal', 'Badminton', 'Basket', 'Voli', 'Tenis'];
        $categories = array_map(static fn (string $name): array => [
            'name'       => $name,
            'created_at' => $now,
            'updated_at' => $now,
        ], $categoryNames);

        $this->db->table('categories')->insertBatch($categories);

        $categoryIds = array_column($this->db->table('categories')->get()->getResultArray(), 'id', 'name');

        $venues = [
            ['Lapangan Futsal A', 'Futsal', 100000, '18:00', '23:00', 'Lapangan rumput sintetis standar nasional, cocok untuk pertandingan 5v5.'],
            ['Lapangan Futsal B', 'Futsal', 90000, '08:00', '22:00', 'Lapangan futsal indoor dengan lantai vinyl berkualitas.'],
            ['Gor Badminton 1', 'Badminton', 60000, '07:00', '21:00', 'Dua lapangan bulu tangkis dengan matras dan penerangan memadai.'],
            ['Gor Badminton 2', 'Badminton', 65000, '07:00', '21:00', 'Lapangan bulu tangkis indoor dengan net standar BWF.'],
            ['Lapangan Basket Induk', 'Basket', 150000, '06:00', '22:00', 'Lapangan basket outdoor standar FIBA dengan ring adjustable.'],
            ['Lapangan Basket Mini', 'Basket', 80000, '06:00', '20:00', 'Lapangan basket half-court untuk latihan dasar.'],
            ['Gor Voli Utama', 'Voli', 75000, '08:00', '21:00', 'Lapangan voli indoor dengan net dan garis sesuai standar PBVSI.'],
            ['Lapangan Voli Pantai', 'Voli', 90000, '08:00', '18:00', 'Lapangan voli pasir untuk latihan dan rekreasi.'],
            ['Lapangan Tenis 1', 'Tenis', 200000, '06:00', '21:00', 'Hard court dua lapis dengan penerangan malam hari.'],
            ['Lapangan Tenis 2', 'Tenis', 200000, '06:00', '21:00', 'Lapangan tenis outdoor dikelilingi pagar kawat tinggi.'],
        ];

        $venueRows = [];

        foreach ($venues as [$name, $category, $price, $open, $close, $description]) {
            $venueRows[] = [
                'category_id'    => $categoryIds[$category],
                'name'           => $name,
                'slug'           => url_title($name, '-', true),
                'price_per_hour' => $price,
                'open_time'      => $open,
                'close_time'     => $close,
                'description'    => $description,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        $this->db->table('venues')->insertBatch($venueRows);

        $venueIds = array_column($this->db->table('venues')->get()->getResultArray(), 'id', 'name');

        $memberIds = array_column(
            $this->db->table('users')->whereIn('role', ['member'])->get()->getResultArray(),
            'id',
            'username'
        );

        $statuses = ['pending', 'approved', 'completed', 'rejected', 'cancelled'];
        $bookings = [];
        mt_srand(2026);

        foreach (range(1, 20) as $i) {
            $venueKeys = array_keys($venueIds);
            $venueName = $venueKeys[array_rand($venueKeys)];
            $memberKey = array_keys($memberIds)[mt_rand(0, count($memberIds) - 1)];
            $date      = date('Y-m-d', strtotime('-' . mt_rand(0, 150) . ' days'));
            $hour      = mt_rand(8, 19);
            $duration  = mt_rand(1, 2);

            $bookings[] = [
                'user_id'        => $memberIds[$memberKey],
                'venue_id'       => $venueIds[$venueName],
                'booking_date'   => $date,
                'start_time'     => sprintf('%02d:00', $hour),
                'duration_hours' => $duration,
                'status'         => $i <= 4 ? 'pending' : $statuses[mt_rand(0, 4)],
                'note'           => $i % 3 === 0 ? 'Mohon disiapkan keranjang bola.' : null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        $this->db->table('bookings')->insertBatch($bookings);
    }
}
