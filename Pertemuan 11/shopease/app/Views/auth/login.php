<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 p-4">
                <h3 class="fw-bold text-center mb-1">Masuk</h3>
                <p class="text-muted text-center small mb-4">Akses akun ShopEase kamu</p>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif ?>

                <form method="post" action="<?= url_to('auth.attempt') ?>">
                    <div class="mb-3">
                    <?= csrf_field() ?>
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email"
                               value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <button class="btn btn-se w-100" type="submit">Masuk</button>
                </form>

                <p class="text-center small mt-3 mb-0">
                    Belum punya akun? <a href="<?= url_to('auth.register') ?>">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
