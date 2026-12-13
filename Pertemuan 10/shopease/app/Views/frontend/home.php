<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="hero py-5">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="fw-bold display-5">Belanja Mudah, Cepat, dan Aman</h1>
                <p class="lead mb-4">Ribuan produk kebutuhan harian dengan harga bersahabat. Gratis ongkir untuk pembelian di atas Rp100.000.</p>

                <form class="d-flex bg-white rounded-3 p-2 shadow" method="get" action="<?= url_to('catalog') ?>">
                    <input class="form-control border-0" type="search" name="q" placeholder="Mau belanja apa hari ini?">
                    <button class="btn btn-se px-4" type="submit">Cari</button>
                </form>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <?php foreach ($featured as $product): ?>
                        <div class="col-6">
                            <a class="d-block bg-white bg-opacity-10 rounded-3 p-3 text-white text-decoration-none h-100"
                               href="<?= url_to('product.detail', $product['slug']) ?>">
                                <small class="text-white-50">Featured</small>
                                <div class="fw-semibold"><?= esc($product['name']) ?></div>
                                <div class="text-warning fw-bold"><?= App\Libraries\Catalog::rupiah($product['price']) ?></div>
                            </a>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4 text-center">
        <?php
        $perks = [
            ['truck', 'Pengiriman Kilat', 'Paket tiba di hari yang sama untuk kota besar.'],
            ['shield-check', 'Pembayaran Aman', 'Transaksi terenkripsi dengan banyak metode pembayaran.'],
            ['arrow-repeat', 'Garansi 7 Hari', 'Mudah mengembalikan barang bila tidak sesuai.'],
            ['headset', 'CS 24/7', 'Tim support siap membantu kapan pun kamu butuh.'],
        ];
        foreach ($perks as [$icon, $title, $desc]): ?>
            <div class="col-6 col-lg-3">
                <div class="step-icon mx-auto mb-2"><i class="bi bi-<?= $icon ?>"></i></div>
                <h6 class="fw-semibold"><?= $title ?></h6>
                <p class="small text-muted mb-0"><?= $desc ?></p>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="container py-2">
    <h2 class="fw-bold text-center mb-4">Jelajahi Kategori</h2>
    <div class="row g-3">
        <?php foreach ($categories as $category): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a class="category-tile card text-center h-100"
                   href="<?= url_to('category', $category['slug']) ?>">
                    <div class="card-body">
                        <div class="step-icon mx-auto mb-2"><i class="bi bi-<?= esc($category['icon']) ?>"></i></div>
                        <div class="fw-semibold"><?= esc($category['name']) ?></div>
                        <small class="text-muted"><?= $categoryCount[$category['id']] ?? 0 ?> produk</small>
                    </div>
                </a>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Produk Unggulan</h2>
        <a class="btn btn-outline-primary btn-sm" href="<?= url_to('catalog') ?>">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php foreach ($featured as $product): ?>
            <?= view('frontend/products/_card', ['product' => $product]) ?>
        <?php endforeach ?>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Cara Belanja di ShopEase</h2>
        <div class="row g-4">
            <?php
            $steps = [
                ['Daftar akun', 'Buat akun gratis dengan email aktif kamu.'],
                ['Pilih produk', 'Telusuri katalog, baca deskripsi, dan masukkan ke keranjang.'],
                ['Bayar', 'Selesaikan pembayaran lewat transfer, e-wallet, atau COD.'],
                ['Terima barang', 'Paket dikirim cepat dan bisa dilacak sampai tiba.'],
            ];
            foreach ($steps as $i => [$title, $desc]): ?>
                <div class="col-6 col-lg-3 text-center">
                    <div class="step-icon mx-auto mb-2 fw-bold"><?= $i + 1 ?></div>
                    <h6 class="fw-semibold"><?= $title ?></h6>
                    <p class="small text-muted mb-0"><?= $desc ?></p>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Produk Terbaru</h2>
        <a class="btn btn-outline-primary btn-sm" href="<?= base_url('products?' . http_build_query(['sort' => 'terbaru'])) ?>">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php foreach ($latest as $product): ?>
            <?= view('frontend/products/_card', ['product' => $product]) ?>
        <?php endforeach ?>
    </div>
</section>

<section class="container pb-5">
    <div class="bg-se text-white rounded-4 p-5 text-center">
        <h3 class="fw-bold">Bergabung dengan ShopEase Sekarang</h3>
        <p class="mb-4">Dapatkan voucher 15% untuk pembelian pertamamu saat mendaftar.</p>
        <a class="btn btn-light fw-semibold px-4" href="<?= url_to('auth.register') ?>">Daftar Gratis</a>
    </div>
</section>

<?= $this->endSection() ?>
