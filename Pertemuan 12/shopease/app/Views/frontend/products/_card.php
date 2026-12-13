<?php ?>
<div class="col-6 col-md-4 col-lg-3">
    <div class="card product-card">
        <a class="card-img-top" href="<?= url_to('product.detail', $product['slug']) ?>">
            <i class="bi bi-box-seam"></i>
        </a>
        <div class="card-body d-flex flex-column">
            <span class="badge bg-secondary-subtle text-secondary align-self-start mb-1">
                <?= esc($product['category']) ?>
            </span>
            <?php if ((int) $product['stock'] === 0): ?>
                <span class="badge text-bg-danger align-self-start mb-1">Stok habis</span>
            <?php elseif ($product['stock'] < 10): ?>
                <span class="badge text-bg-warning align-self-start mb-1">Sisa <?= $product['stock'] ?></span>
            <?php endif ?>

            <a class="text-decoration-none text-dark fw-semibold"
               href="<?= url_to('product.detail', $product['slug']) ?>">
                <?= esc($product['name']) ?>
            </a>

            <div class="text-danger fw-bold mt-1"><?= rupiah($product['price']) ?></div>
            <small class="text-muted"><i class="bi bi-eye"></i> <?= $product['sold'] ?> terjual</small>
        </div>
    </div>
</div>
