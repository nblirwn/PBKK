<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="gc-page-head container">
    <div class="meta mb-1"><?= esc($venue['category_name']) ?></div>
    <h1><?= esc($venue['name']) ?></h1>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="gc-card">
                <div class="card-body">
                    <p><?= esc($venue['description'] ?? '-') ?></p>
                    <table class="table gc-table gc-spec mb-0">
                        <tr><th>Rate per hour</th><td><?= rupiah($venue['price_per_hour']) ?></td></tr>
                        <tr><th>Operating hours</th><td><?= esc(substr($venue['open_time'], 0, 5)) ?> – <?= esc(substr($venue['close_time'], 0, 5)) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="gc-card">
                <div class="card-body d-grid gap-2">
                    <?php if (session('user_role') === 'member'): ?>
                        <a class="btn btn-accent" href="<?= site_url('member/bookings/new/' . $venue['id']) ?>">Request booking</a>
                    <?php elseif (session('user_id') === null): ?>
                        <a class="btn btn-accent" href="<?= site_url('login') ?>">Sign in to book</a>
                    <?php endif; ?>
                    <a class="btn btn-ghost" href="<?= site_url('venues') ?>">Back to catalog</a>
                </div>
            </div>
        </div>
    </div>

    <?php if ($others !== []): ?>
        <div class="mt-5">
            <h6 class="text-muted mb-3">Other venues in <?= esc($venue['category_name']) ?></h6>
            <div class="row g-3">
                <?php foreach ($others as $other): ?>
                    <div class="col-md-4">
                        <div class="gc-card">
                            <div class="card-body">
                                <h6 class="card-title mb-1"><?= esc($other['name']) ?></h6>
                                <div class="d-flex justify-content-between">
                                    <span class="meta"><?= rupiah($other['price_per_hour']) ?>/hour</span>
                                    <a class="small text-decoration-none" href="<?= site_url('venues/' . $other['slug']) ?>">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
