<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

<div class="row mb-4">
    <?php
    $cards = [
        ['Total bookings', $stats['total']],
        ['Pending approval', $stats['pending']],
        ['Approved', $stats['approved']],
        ['Active booking limit', $site->maxActiveBookings],
    ];
    foreach ($cards as [$label, $value]): ?>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card h-100 py-3 px-3">
                <div class="label mb-1"><?= $label ?></div>
                <div class="value"><?= $value ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header py-3 bg-white"><h6 class="m-0 font-weight-bold text-gray-800">My active bookings</h6></div>
            <div class="card-body">
                <?php if ($upcoming === []): ?>
                    <p class="text-muted mb-0">No active bookings yet. <a href="<?= site_url('venues') ?>">Request a new booking</a>.</p>
                <?php else: ?>
                    <table class="table gc-table">
                        <thead><tr><th>Venue</th><th>Schedule</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php foreach ($upcoming as $booking): ?>
                            <tr>
                                <td><?= esc($booking['venue_name']) ?></td>
                                <td><?= esc($booking['booking_date']) ?> <?= esc(substr($booking['start_time'], 0, 5)) ?></td>
                                <td><span class="badge badge-<?= booking_badge($booking['status']) ?>"><?= booking_label($booking['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header py-3 bg-white"><h6 class="m-0 font-weight-bold text-gray-800">Popular venues</h6></div>
            <div class="card-body">
                <table class="table gc-table mb-0">
                    <tbody>
                    <?php foreach ($venues as $venue): ?>
                        <tr>
                            <td><a class="text-decoration-none" href="<?= site_url('venues/' . $venue['slug']) ?>"><?= esc($venue['name']) ?></a></td>
                            <td class="text-right text-muted"><?= rupiah($venue['price_per_hour']) ?>/hour</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
