<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="gc-page-head container">
    <h1>Venues</h1>
    <p>Search by name, then filter by category.</p>
</div>

<div class="container">
    <form class="row g-2 mb-4" method="get" action="<?= site_url('venues') ?>">
        <div class="col-md-5">
            <input class="form-control" name="q" placeholder="Search venues" value="<?= esc((string) $keyword) ?>">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="category">
                <option value="0">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-accent w-100">Search</button>
        </div>
    </form>

    <?php if ($venues === []): ?>
        <div class="gc-card"><div class="card-body text-muted">No venues match your search.</div></div>
    <?php endif; ?>

    <div class="row g-3">
        <?php foreach ($venues as $venue): ?>
            <div class="col-md-4">
                <div class="card gc-card venue-card">
                    <div class="card-body">
                        <div class="meta mb-1"><?= esc($venue['category_name']) ?></div>
                        <h6 class="card-title"><?= esc($venue['name']) ?></h6>
                        <p class="meta mb-2"><?= esc(character_limiter(strip_tags($venue['description']), 90)) ?></p>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="price"><?= rupiah($venue['price_per_hour']) ?><span class="meta">/hour</span></span>
                            <span class="meta"><?= esc(substr($venue['open_time'], 0, 5)) ?>–<?= esc(substr($venue['close_time'], 0, 5)) ?></span>
                        </div>
                        <a class="btn btn-ghost btn-sm w-100" href="<?= site_url('venues/' . $venue['slug']) ?>">View venue</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4"><?= $pager->links() ?></div>
</div>

<?= $this->endSection() ?>
