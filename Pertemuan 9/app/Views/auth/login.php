<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="gc-auth">
    <div class="gc-card">
        <div class="card-body p-4">
                <h3 class="card-title mb-1">Sign in</h3>
            <p class="meta mb-4">Use a member or admin account.</p>

            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger py-2 small"><?= esc(session('error')) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                    <div class="mb-3">
                    <label class="form-label small">Username</label>
                    <input class="form-control" name="username" value="<?= old('username') ?>" autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small">Password</label>
                    <input type="password" class="form-control" name="password">
                </div>
                <button class="btn btn-accent w-100">Sign in</button>
            </form>

            <hr class="my-4">
                    <p class="meta mb-0">Demo accounts. Admin <code>admin / admin123</code>, member <code>demo / demo123</code></p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
