<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="gc-intro">
    <div class="container">
        <h1 class="mb-2">Book a sports venue without the hassle</h1>
        <p class="mb-4">Request rentals for futsal, badminton, basketball, volleyball, or tennis courts. Booked slots are never double-booked.</p>
        <a class="btn btn-lg px-4" href="<?= site_url('venues') ?>">Browse venues</a>
    </div>
</section>

<div class="container">
    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="gc-stat">
                <div class="value"><?= $stats['venues'] ?></div>
                <div class="label">Registered venues</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="gc-stat">
                <div class="value"><?= $stats['bookings'] ?></div>
                <div class="label">Recorded bookings</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="gc-stat">
                <div class="value"><?= count($categories) ?></div>
                <div class="label">Sports categories</div>
            </div>
        </div>
    </div>

    <div class="mt-5 pt-2">
        <h5 class="mb-3">Categories</h5>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($categories as $category): ?>
                <a class="gc-cat-link" href="<?= site_url('venues?category=' . $category['id']) ?>">
                    <?= esc($category['name']) ?> <small><?= $category['venue_count'] ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="mt-5 pt-2">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Latest venues</h5>
            <a class="small text-decoration-none" href="<?= site_url('venues') ?>">All venues</a>
        </div>

        <div class="row g-3">
            <?php foreach ($venues as $venue): ?>
                <div class="col-md-4">
                    <div class="card gc-card venue-card">
                        <div class="card-body">
                            <div class="meta mb-1"><?= esc($venue['category_name']) ?></div>
                            <h6 class="card-title"><?= esc($venue['name']) ?></h6>
                            <p class="meta mb-2"><?= esc(character_limiter(strip_tags($venue['description']), 90)) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price"><?= rupiah($venue['price_per_hour']) ?><span class="meta">/hour</span></span>
                                <a class="btn btn-ghost btn-sm" href="<?= site_url('venues/' . $venue['slug']) ?>">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
