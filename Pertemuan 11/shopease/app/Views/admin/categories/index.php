<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Kategori</h1>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Slug</th><th>Jumlah Produk</th><th style="width:230px"></th></tr></thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><i class="bi bi-<?= esc($category['icon']) ?> me-1 text-se"></i><?= esc($category['name']) ?></td>
                                <td class="small text-muted"><?= esc($category['slug']) ?></td>
                                <td><?= $category['product_count'] ?></td>
                                <td>
                                    <form class="d-flex gap-2" method="post" action="<?= url_to('admin.category.update', $category['id']) ?>">
                                        <input class="form-control form-control-sm" type="text" name="name" value="<?= esc($category['name']) ?>">
                    <?= csrf_field() ?>
                                        <button class="btn btn-outline-primary btn-sm" type="submit">Ubah</button>
                                    </form>
                                    <form method="post" action="<?= url_to('admin.category.delete', $category['id']) ?>" class="mt-1"
                                          onsubmit="return confirm('Hapus kategori ini?')">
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
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Tambah Kategori</h5>
            <?php $fieldErrors = session()->getFlashdata('errors') ?? []; if ($fieldErrors !== []): ?>
                <div class="alert alert-danger small">
                    <?php foreach ($fieldErrors as $error): ?><?= esc($error) ?><br><?php endforeach ?>
                </div>
            <?php endif ?>
            <form method="post" action="<?= url_to('admin.category.store') ?>">
                <div class="mb-3">
                    <?= csrf_field() ?>
                    <label class="form-label">Nama Kategori</label>
                    <input class="form-control" type="text" name="name" value="<?= esc(old('name')) ?>" placeholder="Misal: Olahraga" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ikon Bootstrap Icons <span class="text-muted small">(opsional)</span></label>
                    <input class="form-control" type="text" name="icon" value="<?= esc(old('icon')) ?>" placeholder="bicycle">
                </div>
                <button class="btn btn-se w-100" type="submit">Simpan</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
