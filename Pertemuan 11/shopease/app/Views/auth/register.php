<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 p-4">
                <h3 class="fw-bold text-center mb-1">Daftar</h3>
                <p class="text-muted text-center small mb-4">Buat akun ShopEase baru</p>

                <?php $fieldErrors = session()->getFlashdata('errors') ?? []; if ($fieldErrors !== []): ?>
                    <div class="alert alert-danger small">
                        <?php foreach ($fieldErrors as $error): ?>
                            <?= esc($error) ?><br>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>

                <form method="post" action="<?= url_to('auth.store') ?>">
                    <div class="mb-3">
                    <?= csrf_field() ?>
                        <label class="form-label">Nama Lengkap</label>
                        <input class="form-control" type="text" name="name" value="<?= esc(old('name')) ?>" placeholder="Nama kamu" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" placeholder="Min. 8 karakter, huruf + angka" required>
                        <div class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Ulangi Password</label>
                        <input class="form-control" type="password" name="confirm" required>
                    </div>
                    <button class="btn btn-se w-100" type="submit">Daftar</button>
                </form>

                <p class="text-center small mt-3 mb-0">
                    Sudah punya akun? <a href="<?= url_to('auth.login') ?>">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
