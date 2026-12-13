<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4">
                <h3 class="fw-bold text-center mb-1">Daftar</h3>
                <p class="text-muted text-center small mb-4">Buat akun ShopEase baru, gratis</p>

                <form method="post" action="#">
                    <div class="mb-3">
                        <label class="form-label">Nama lengkap</label>
                        <input class="form-control" type="text" name="name" placeholder="Nama kamu" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" placeholder="Minimal 8 karakter" minlength="8" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Konfirmasi password</label>
                        <input class="form-control" type="password" name="password_confirm" placeholder="Ulangi password" minlength="8" required>
                    </div>
                    <button class="btn btn-se w-100" type="submit">Buat Akun</button>
                </form>

                <p class="text-center small mt-3 mb-0">
                    Sudah punya akun? <a href="<?= url_to('auth.login') ?>">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
