<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <h1 class="fw-bold mb-1">Katalog Produk</h1>
    <p class="text-muted"><?= $total ?> produk ditemukan</p>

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

                    <?php
    $catalogUrl = static function (int $p) use ($keyword, $category, $sort): string {
        return base_url('products?' . http_build_query(['q' => $keyword, 'category' => $category, 'sort' => $sort, 'page' => $p]));
    };
    ?>
    <?php if ($totalPages > 1): ?>
                    <nav class="mt-5" aria-label="Navigasi halaman">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= $catalogUrl($page - 1) ?>">&laquo;</a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= $catalogUrl($i) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor ?>
                            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= $catalogUrl($page + 1) ?>">&raquo;</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif ?>
            <?php endif ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
