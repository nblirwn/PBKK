<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold mb-3">Tambah Alamat</h3>

                <?php $fieldErrors = session()->getFlashdata('errors') ?? []; if ($fieldErrors !== []): ?>
                    <div class="alert alert-danger small">
                        <?php foreach ($fieldErrors as $error): ?>
                            <?= esc($error) ?><br>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>

                <form method="post" action="<?= url_to('address.store') ?>">
                    <div class="mb-3">
                    <?= csrf_field() ?>
                        <label class="form-label">Label</label>
                        <input class="form-control" type="text" name="label" value="<?= esc(old('label')) ?>" placeholder="Rumah / Kos" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerima</label>
                        <input class="form-control" type="text" name="receiver" value="<?= esc(old('receiver')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input class="form-control" type="text" name="phone" value="<?= esc(old('phone')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" name="address" rows="3" required><?= esc(old('address')) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-7 mb-3">
                            <label class="form-label">Kota</label>
                            <input class="form-control" type="text" name="city" value="<?= esc(old('city')) ?>" required>
                        </div>
                        <div class="col-5 mb-3">
                            <label class="form-label">Kode Pos</label>
                            <input class="form-control" type="text" name="postal_code" value="<?= esc(old('postal_code')) ?>" required>
                        </div>
                    </div>
                    <button class="btn btn-se w-100" type="submit">Simpan Alamat</button>
                    <a class="btn btn-link w-100 mt-1" href="<?= url_to('address.index') ?>">Batal</a>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
