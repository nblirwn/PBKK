<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

<div class="row mb-4">
    <?php
    $cards = [
        ['Venues', $stats['venues']],
        ['Categories', $stats['categori']],
        ['Registered members', $stats['members']],
        ['Pending bookings', $stats['pending']],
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
    <div class="col-lg-7 mb-4">
        <div class="card mb-4">
            <div class="card-header py-3 bg-white"><h6 class="m-0 font-weight-bold text-gray-800">Bookings per month</h6></div>
            <div class="card-body"><canvas id="monthlyChart" height="150"></canvas></div>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <div class="card mb-4">
            <div class="card-header py-3 bg-white"><h6 class="m-0 font-weight-bold text-gray-800">Venues per category</h6></div>
            <div class="card-body"><canvas id="categoryChart" height="150"></canvas></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-gray-800">Latest requests</h6>
        <a class="small text-decoration-none" href="<?= site_url('admin/bookings') ?>">Manage all bookings</a>
    </div>
    <div class="card-body">
        <?php if ($pendingToday === []): ?>
            <p class="text-muted mb-0">No new requests.</p>
        <?php else: ?>
            <table class="table gc-table">
                <thead><tr><th>No.</th><th>Member</th><th>Venue</th><th>Schedule</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($pendingToday as $booking): ?>
                    <tr>
                        <td><?= $booking['id'] ?></td>
                        <td><?= esc($booking['user_name']) ?></td>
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($monthly['labels']) ?>,
        datasets: [{ label: 'Bookings', data: <?= json_encode($monthly['totals']) ?>, backgroundColor: '#1f5c45' }]
    },
    options: { legend: { display: false }, scales: { yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }] } }
});
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($categories, 'name')) ?>,
        datasets: [{ label: 'Venues', data: <?= json_encode(array_map('intval', array_column($categories, 'venue_count'))) ?>, backgroundColor: '#8aa39a' }]
    },
    options: { legend: { display: false }, scales: { yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }] } }
});
</script>
<?= $this->endSection() ?>
