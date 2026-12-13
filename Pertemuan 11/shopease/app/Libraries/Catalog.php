<?php

namespace App\Libraries;

class Catalog
{
    public static function categories(): array
    {
        return [
            ['id' => 1, 'slug' => 'elektronik',  'name' => 'Elektronik',  'icon' => 'headphones'],
            ['id' => 2, 'slug' => 'fashion',     'name' => 'Fashion',     'icon' => 'bag'],
            ['id' => 3, 'slug' => 'rumah-tangga','name' => 'Rumah Tangga','icon' => 'house-door'],
            ['id' => 4, 'slug' => 'kecantikan',  'name' => 'Kecantikan',  'icon' => 'heart'],
            ['id' => 5, 'slug' => 'olahraga',    'name' => 'Olahraga',    'icon' => 'bicycle'],
            ['id' => 6, 'slug' => 'buku',        'name' => 'Buku',        'icon' => 'journal-bookmark'],
        ];
    }

    public static function category(string $slug): ?array
    {
        foreach (self::categories() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    public static function products(): array
    {
        $rows = [
            [
                'id' => 101, 'slug' => 'tws-earbuds-pro', 'name' => 'TWS Earbuds Pro',
                'price' => 249000, 'stock' => 42, 'sold' => 310, 'status' => 'aktif',
                'featured' => true, 'created_at' => '2026-12-02',
                'category_id' => 1, 'category' => 'Elektronik',
                'description' => 'Earbuds dengan Active Noise Cancelling, baterai 24 jam, dan bluetooth 5.3.',
            ],
            [
                'id' => 102, 'slug' => 'smart-lampu-led', 'name' => 'Smart Lampu LED WiFi',
                'price' => 89000, 'stock' => 8, 'sold' => 156, 'status' => 'aktif',
                'featured' => true, 'created_at' => '2026-12-05',
                'category_id' => 1, 'category' => 'Elektronik',
                'description' => 'Lampu LED pintar yang dikendalikan lewat aplikasi dan suara. Mendukung 16 juta warna.',
            ],
            [
                'id' => 103, 'slug' => 'kaos-polos-premium', 'name' => 'Kaos Polos Premium',
                'price' => 75000, 'stock' => 120, 'sold' => 540, 'status' => 'aktif',
                'featured' => true, 'created_at' => '2026-11-28',
                'category_id' => 2, 'category' => 'Fashion',
                'description' => 'Kaos cotton combed 30s yang adem dan tidak mudah melar. Tersedia ukuran S sampai XXL.',
            ],
            [
                'id' => 104, 'slug' => 'tas-ransel-laptop', 'name' => 'Tas Ransel Laptop 15.6"',
                'price' => 185000, 'stock' => 25, 'sold' => 208, 'status' => 'aktif',
                'featured' => true, 'created_at' => '2026-12-07',
                'category_id' => 2, 'category' => 'Fashion',
                'description' => 'Ransel anti air dengan kompartemen laptop empuk, port USB, dan saku anti-maling.',
            ],
            [
                'id' => 105, 'slug' => 'air-fryer-3l', 'name' => 'Air Fryer 3 Liter',
                'price' => 599000, 'stock' => 15, 'sold' => 97, 'status' => 'aktif',
                'featured' => false, 'created_at' => '2026-11-20',
                'category_id' => 3, 'category' => 'Rumah Tangga',
                'description' => 'Menggoreng tanpa minyak dengan 8 menu otomatis. Spons keramik bebas PFOA.',
            ],
            [
                'id' => 106, 'slug' => 'set-pisau-dapur', 'name' => 'Set Pisau Dapur 6 Pcs',
                'price' => 165000, 'stock' => 30, 'sold' => 64, 'status' => 'aktif',
                'featured' => false, 'created_at' => '2026-12-01',
                'category_id' => 3, 'category' => 'Rumah Tangga',
                'description' => 'Pisau stainless steel dengan pegangan ergonomis, dilengkapi talenan kayu.',
            ],
            [
                'id' => 107, 'slug' => 'serum-vitamin-c', 'name' => 'Serum Vitamin C 20%',
                'price' => 129000, 'stock' => 9, 'sold' => 421, 'status' => 'aktif',
                'featured' => true, 'created_at' => '2026-12-09',
                'category_id' => 4, 'category' => 'Kecantikan',
                'description' => 'Serum pencerah wajah dengan vitamin C 20% dan niacinamide. BPOM terdaftar.',
            ],
            [
                'id' => 108, 'slug' => 'sunscreen-spf50', 'name' => 'Sunscreen SPF 50 PA++++',
                'price' => 95000, 'stock' => 55, 'sold' => 388, 'status' => 'aktif',
                'featured' => false, 'created_at' => '2026-12-10',
                'category_id' => 4, 'category' => 'Kecantikan',
                'description' => 'Tabir surya ringan, tidak meninggalkan white cast, cocok untuk kulit berminyak.',
            ],
            [
                'id' => 109, 'slug' => 'matras-yoga-6mm', 'name' => 'Matras Yoga Anti Slip 6mm',
                'price' => 119000, 'stock' => 40, 'sold' => 132, 'status' => 'aktif',
                'featured' => false, 'created_at' => '2026-11-25',
                'category_id' => 5, 'category' => 'Olahraga',
                'description' => 'Matras TPE dengan permukaan dua sisi anti slip dan tali pengikat.',
            ],
            [
                'id' => 110, 'slug' => 'dumbbell-adjustable', 'name' => 'Dumbbell Adjustable 10 Kg',
                'price' => 349000, 'stock' => 12, 'sold' => 76, 'status' => 'aktif',
                'featured' => false, 'created_at' => '2026-12-03',
                'category_id' => 5, 'category' => 'Olahraga',
                'description' => 'Sepasang dumbbell dengan piringan besi yang bisa dilepas pas dari 2 kg sampai 10 kg.',
            ],
            [
                'id' => 111, 'slug' => 'buku-algoritma-dasar', 'name' => 'Buku Algoritma & Pemrograman Dasar',
                'price' => 89000, 'stock' => 70, 'sold' => 45, 'status' => 'aktif',
                'featured' => false, 'created_at' => '2026-12-11',
                'category_id' => 6, 'category' => 'Buku',
                'description' => 'Panduan algoritma untuk pemula dengan contoh kode PHP dan Python.',
            ],
            [
                'id' => 112, 'slug' => 'planner-2026', 'name' => 'Planner Harian 2026',
                'price' => 55000, 'stock' => 6, 'sold' => 210, 'status' => 'aktif',
                'featured' => false, 'created_at' => '2026-12-12',
                'category_id' => 6, 'category' => 'Buku',
                'description' => 'Planner 12 bulan dengan halaman to-do list, tracker kebiasaan, dan kertas premium.',
            ],
            [
                'id' => 113, 'slug' => 'produk-lama', 'name' => 'Produk Nonaktif (contoh)',
                'price' => 10000, 'stock' => 0, 'sold' => 5, 'status' => 'nonaktif',
                'featured' => false, 'created_at' => '2026-10-01',
                'category_id' => 1, 'category' => 'Elektronik',
                'description' => 'Produk nonaktif tidak boleh muncul di katalog.',
            ],
        ];

        return array_values(array_filter($rows, static fn ($p) => $p['status'] === 'aktif'));
    }

    public static function product(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    public static function productsInCategory(int $categoryId): array
    {
        return array_values(array_filter(
            self::products(),
            static fn ($p) => $p['category_id'] === $categoryId
        ));
    }

    public static function categoryCounts(): array
    {
        $counts = [];
        foreach (self::categories() as $category) {
            $counts[$category['id']] = count(self::productsInCategory($category['id']));
        }

        return $counts;
    }

    public static function rupiah(int $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}
