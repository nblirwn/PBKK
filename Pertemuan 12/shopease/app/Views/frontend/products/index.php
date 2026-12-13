<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <h1 class="fw-bold mb-1">Katalog Produk</h1>
    <p class="text-muted"><?= $pager->getTotal('catalog') ?> produk ditemukan</p>

    <div class="row g-4">
                <aside class="col-lg-3">
            <form method="get" action="<?= url_to('catalog') ?>" class="card p-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kata kunci</label>
                    <input class="form-control" type="search" name="q" value="<?= esc($keyword) ?>" placeholder="Cari produk…">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select class="form-select" name="category">
                        <option value="">All categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc($cat['slug']) ?>" <?= $category === $cat['slug'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Urutkan</label>
                    <select class="form-select" name="sort">
                        <?php foreach (['terbaru' => 'Terbaru', 'termurah' => 'Harga termurah', 'termahal' => 'Harga tertinggi', 'nama' => 'Nama A-Z'] as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $sort === $key ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <button class="btn btn-se w-100" type="submit"><i class="bi bi-funnel"></i> Terapkan</button>
                <a class="btn btn-link w-100 mt-1" href="<?= url_to('catalog') ?>">Reset</a>
            </form>
        </aside>

                <div class="col-lg-9">
            <?php if ($products === []): ?>
                <div class="alert alert-light border text-center py-5">
                    <i class="bi bi-search fs-1 d-block text-muted mb-2"></i>
                    Tidak ada produk yang cocok dengan pencarianmu.
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <?= view('frontend/products/_card', ['product' => $product]) ?>
                    <?php endforeach ?>
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    <?= $pager->links('catalog') ?>
                </div>
            <?php endif ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
