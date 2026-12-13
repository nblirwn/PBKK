<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Produk</h1>
    <a class="btn btn-se" href="<?= url_to('admin.product.create') ?>"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-4">
        <select class="form-select" name="category">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= esc($category['name']) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="status">
            <option value="">Semua status</option>
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-se w-100">Filter</button></div>
</form>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Terjual</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($product['name']) ?></td>
                        <td><?= esc($product['category']) ?></td>
                        <td><?= rupiah($product['price']) ?></td>
                        <td><?= $product['stock'] ?></td>
                        <td><?= $product['sold'] ?></td>
                        <td>
                            <span class="badge <?= $product['status'] === 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= esc($product['status']) ?>
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <a class="btn btn-outline-primary btn-sm" href="<?= url_to('admin.product.edit', $product['id']) ?>">Ubah</a>
                            <form class="d-inline" method="post" action="<?= url_to('admin.product.delete', $product['id']) ?>"
                                  onsubmit="return confirm('Hapus / nonaktifkan produk ini?')">
                    <?= csrf_field() ?>
                                <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
