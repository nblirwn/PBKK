<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0"><i class="bi bi-geo-alt me-2"></i>Alamat Pengiriman</h1>
        <a class="btn btn-se" href="<?= url_to('address.create') ?>"><i class="bi bi-plus-lg"></i> Tambah Alamat</a>
    </div>

    <div class="row g-3">
        <?php if ($addresses === []): ?>
            <div class="col-12">
                <div class="alert alert-light border text-center py-5">
                    <i class="bi bi-geo fs-1 d-block text-muted mb-2"></i>
                    Belum ada alamat tersimpan.
                </div>
            </div>
        <?php endif ?>

        <?php foreach ($addresses as $address): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span class="badge bg-se mb-2"><?= esc($address['label']) ?></span>
                            <div class="d-flex gap-1">
                                <a class="btn btn-outline-secondary btn-sm" href="<?= url_to('address.edit', $address['id']) ?>"><i class="bi bi-pencil"></i></a>
                                <form method="post" action="<?= url_to('address.delete', $address['id']) ?>"
                                      onsubmit="return confirm('Hapus alamat ini?')">
                    <?= csrf_field() ?>
                                <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                        <strong><?= esc($address['receiver']) ?></strong> - <?= esc($address['phone']) ?>
                        <p class="text-muted small mb-0">
                            <?= esc($address['address']) ?>, <?= esc($address['city']) ?> <?= esc($address['postal_code']) ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<?= $this->endSection() ?>
