<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4"><?= $product === null ? 'Tambah Produk' : 'Ubah Produk' ?></h1>

<?php $fieldErrors = session()->getFlashdata('errors') ?? []; if ($fieldErrors !== []): ?>
    <div class="alert alert-danger">
        <?php foreach ($fieldErrors as $error): ?><?= esc($error) ?><br><?php endforeach ?>
    </div>
<?php endif ?>
<?php if (session()->getFlashdata('upload_error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('upload_error')) ?></div>
<?php endif ?>

<div class="card border-0 shadow-sm p-4">
    <form method="post" enctype="multipart/form-data"
          action="<?= $product === null ? url_to('admin.product.store') : url_to('admin.product.update', $product['id']) ?>">
        <div class="row g-3">
                    <?= csrf_field() ?>
            <div class="col-md-8 mb-3">
                <label class="form-label">Nama Produk</label>
                <input class="form-control" type="text" name="name" value="<?= esc($product['name'] ?? old('name')) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Kategori</label>
                <select class="form-select" name="category_id" required>
                    <?php foreach ((new \App\Models\CategoryModel())->findAll() as $category): ?>
                        <option value="<?= $category['id'] ?>" <?= (int) ($product['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>>
                            <?= esc($category['name']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input class="form-control" type="number" name="price" min="1" value="<?= esc($product['price'] ?? old('price')) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stok</label>
                <input class="form-control" type="number" name="stock" min="0" value="<?= esc($product['stock'] ?? old('stock', 0)) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="aktif" <?= ($product['status'] ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($product['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="description" rows="4"><?= esc($product['description'] ?? old('description')) ?></textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Foto Produk (PNG/JPG/WebP, maks 2 MB)</label>
                <input class="form-control" type="file" name="photo" accept="image/png,image/jpeg,image/webp">
            </div>
            <div class="col-md-6 mb-3 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="featured" value="1"
                        <?= ! empty($product['featured']) ? 'checked' : '' ?>>
                    <label class="form-check-label">Tampilkan sebagai produk unggulan</label>
                </div>
            </div>
        </div>
        <button class="btn btn-se px-4" type="submit">Simpan</button>
        <a class="btn btn-link" href="<?= url_to('admin.product.index') ?>">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
