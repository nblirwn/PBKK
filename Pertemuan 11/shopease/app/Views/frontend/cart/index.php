<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <h1 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h1>

    <?php if (! empty($issues)): ?>
        <div class="alert alert-warning">
            <?php foreach ($issues as $issue): ?>
                <?= esc($issue) ?><br>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <?php if ($items === []): ?>
        <div class="alert alert-light border text-center py-5">
            <i class="bi bi-cart-x fs-1 d-block text-muted mb-2"></i>
            Keranjangmu masih kosong.
            <div class="mt-3"><a class="btn btn-se" href="<?= url_to('catalog') ?>">Belanja sekarang</a></div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Produk</th><th>Harga</th><th style="width:120px">Jumlah</th><th>Subtotal</th><th></th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>
                                            <a class="fw-semibold text-decoration-none text-dark" href="<?= url_to('product.detail', $item['slug']) ?>">
                                                <?= esc($item['name']) ?>
                                            </a>
                                            <div class="small text-muted">Stok: <?= $item['stock'] ?></div>
                                        </td>
                                        <td><?= rupiah($item['price']) ?></td>
                                        <td>
                                            <form method="post" action="<?= url_to('cart.update', $item['id']) ?>" class="input-group input-group-sm">
                    <?= csrf_field() ?>
                                                <input class="form-control" type="number" name="qty" min="1" max="<?= $item['stock'] ?>" value="<?= $item['qty'] ?>">
                                                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-check"></i></button>
                                            </form>
                                        </td>
                                        <td class="fw-semibold"><?= rupiah($item['line_total']) ?></td>
                                        <td>
                                            <form method="post" action="<?= url_to('cart.remove', $item['id']) ?>">
                                                <button class="btn btn-outline-danger btn-sm" type="submit" title="Hapus">
                    <?= csrf_field() ?><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Ringkasan</h5>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
                    <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span><?= rupiah($shippingCost) ?></span></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span><?= rupiah($total) ?></span></div>
                    <a class="btn btn-se w-100 mt-3" href="<?= url_to('checkout') ?>">Lanjut ke Checkout</a>
                </div>
            </div>
        </div>
    <?php endif ?>
</section>

<?= $this->endSection() ?>
