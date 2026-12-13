<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= url_to('catalog') ?>">Catalog</a></li>
            <li class="breadcrumb-item"><a href="<?= url_to('category', esc($product['category'])) ?>"><?= esc($product['category']) ?></a></li>
            <li class="breadcrumb-item active"><?= esc($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-lg-6">
            <div class="card-img-top rounded-4 border d-grid" style="height:380px; font-size:7rem; background:#eef2fb;">
                <i class="bi bi-box-seam align-self-center"></i>
            </div>
        </div>

        <div class="col-lg-6">
            <span class="badge bg-secondary-subtle text-secondary"><?= esc($product['category']) ?></span>
            <h1 class="fw-bold mt-2"><?= esc($product['name']) ?></h1>

            <p class="fs-3 text-danger fw-bold"><?= App\Libraries\Catalog::rupiah($product['price']) ?></p>

            <ul class="list-unstyled small text-muted mb-4">
                <li><i class="bi bi-box2"></i> Stock: <?= $product['stock'] ?> pcs</li>
                <li><i class="bi bi-eye"></i> Terjual: <?= $product['sold'] ?> kali</li>
                <li><i class="bi bi-shield-check"></i> Garansi uang kembali 7 hari</li>
            </ul>

            <p><?= esc($product['description']) ?></p>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-se btn-lg"><i class="bi bi-cart-plus"></i> Tambah ke Keranjang</button>
                <button class="btn btn-outline-primary btn-lg">Beli Sekarang</button>
            </div>
        </div>
    </div>

    <?php if ($related !== []): ?>
        <h2 class="fw-bold mt-5 mb-4">Produk Serupa</h2>
        <div class="row g-4">
            <?php foreach ($related as $item): ?>
                <?= view('frontend/products/_card', ['product' => $item]) ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>

<?= $this->endSection() ?>
