<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Manajemen Stok</h1>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th style="width:160px">Ubah Stok</th></tr></thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= esc($product['name']) ?></td>
                        <td><?= esc($product['category']) ?></td>
                        <td><?= rupiah($product['price']) ?></td>
                        <td>
                            <?php if ((int) $product['stock'] === 0): ?>
                                <span class="badge text-bg-danger">0 (habis)</span>
                            <?php elseif ((int) $product['stock'] < 10): ?>
                                <span class="badge text-bg-warning"><?= $product['stock'] ?></span>
                            <?php else: ?>
                                <?= $product['stock'] ?>
                            <?php endif ?>
                        </td>
                        <td>
                            <form class="input-group input-group-sm" method="post" action="<?= url_to('admin.stock.update') ?>">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <?= csrf_field() ?>
                                <input class="form-control" type="number" name="stock" min="0" value="<?= $product['stock'] ?>">
                                <button class="btn btn-outline-primary" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
