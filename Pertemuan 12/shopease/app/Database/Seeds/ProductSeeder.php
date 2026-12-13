<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['tws-earbuds-pro', 'TWS Earbuds Pro', 249000, 42, 310, 1, 'aktif', 1, '2026-12-02', 'Earbuds dengan Active Noise Cancelling, baterai 24 jam, dan bluetooth 5.3.'],
            ['smart-lampu-led', 'Smart Lampu LED WiFi', 89000, 8, 156, 1, 'aktif', 1, '2026-12-05', 'Lampu LED pintar yang dikendalikan lewat aplikasi dan suara. Mendukung 16 juta warna.'],
            ['kaos-polos-premium', 'Kaos Polos Premium', 75000, 120, 540, 2, 'aktif', 1, '2026-11-28', 'Kaos cotton combed 30s yang adem dan tidak mudah melar. Tersedia ukuran S sampai XXL.'],
            ['tas-ransel-laptop', 'Tas Ransel Laptop 15.6 inch', 185000, 25, 208, 2, 'aktif', 1, '2026-12-07', 'Ransel anti air dengan kompartemen laptop empuk, port USB, dan saku anti-maling.'],
            ['air-fryer-3l', 'Air Fryer 3 Liter', 599000, 15, 97, 3, 'aktif', 0, '2026-11-20', 'Menggoreng tanpa minyak dengan 8 menu otomatis. Spons keramik bebas PFOA.'],
            ['set-pisau-dapur', 'Set Pisau Dapur 6 Pcs', 165000, 30, 64, 3, 'aktif', 0, '2026-12-01', 'Pisau stainless steel dengan pegangan ergonomis, dilengkapi talenan kayu.'],
            ['serum-vitamin-c', 'Serum Vitamin C 20%', 129000, 9, 421, 4, 'aktif', 1, '2026-12-09', 'Serum pencerah wajah dengan vitamin C 20% dan niacinamide. BPOM terdaftar.'],
            ['sunscreen-spf50', 'Sunscreen SPF 50 PA++++', 95000, 55, 388, 4, 'aktif', 0, '2026-12-10', 'Tabir surya ringan, tidak meninggalkan white cast, cocok untuk kulit berminyak.'],
            ['matras-yoga-6mm', 'Matras Yoga Anti Slip 6mm', 119000, 40, 132, 5, 'aktif', 0, '2026-11-25', 'Matras TPE dengan permukaan dua sisi anti slip dan tali pengikat.'],
            ['dumbbell-adjustable', 'Dumbbell Adjustable 10 Kg', 349000, 12, 76, 5, 'aktif', 0, '2026-12-03', 'Sepasang dumbbell dengan piringan besi yang bisa dilepas pas dari 2 kg sampai 10 kg.'],
            ['buku-algoritma-dasar', 'Buku Algoritma dan Pemrograman Dasar', 89000, 70, 45, 6, 'aktif', 0, '2026-12-11', 'Panduan algoritma untuk pemula dengan contoh kode PHP dan Python.'],
            ['planner-2026', 'Planner Harian 2026', 55000, 6, 210, 6, 'aktif', 0, '2026-12-12', 'Planner 12 bulan dengan halaman to-do list, tracker kebiasaan, dan kertas premium.'],
        ];

        foreach ($rows as [$slug, $name, $price, $stock, $sold, $categoryId, $status, $featured, $createdAt, $description]) {
            $this->db->table('products')->insert([
                'category_id' => $categoryId,
                'slug'        => $slug,
                'name'        => $name,
                'price'       => $price,
                'stock'       => $stock,
                'sold'        => $sold,
                'description' => $description,
                'status'      => $status,
                'featured'    => $featured,
                'created_at'  => $createdAt . ' 09:00:00',
            ]);
        }
    }
}
