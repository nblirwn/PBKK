<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">My bookings</h1>

<div class="mb-3">
    <?php foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'completed' => 'Completed', 'rejected' => 'Rejected', 'cancelled' => 'Cancelled'] as $key => $label): ?>
        <a class="btn <?= $status === $key ? 'btn-success' : 'btn-outline-success' ?>" href="<?= site_url('member/bookings' . ($key === '' ? '' : '?status=' . $key)) ?>"><?= $label ?></a>
    <?php endforeach; ?>
</div>

<div class="card shadow">
    <div class="card-body">
        <?php if ($bookings === []): ?>
            <p class="text-muted mb-0">No bookings with this status.</p>
        <?php else: ?>
            <table class="table">
                <thead><tr><th>No.</th><th>Venue</th><th>Schedule</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= $booking['id'] ?></td>
                        <td><?= esc($booking['venue_name']) ?></td>
                        <td><?= esc($booking['booking_date']) ?><br><small><?= esc(substr($booking['start_time'], 0, 5)) ?> for <?= $booking['duration_hours'] ?> hour(s)</small></td>
                        <td><?= rupiah((float) $booking['price_per_hour'] * (int) $booking['duration_hours']) ?></td>
                        <td><span class="badge badge-<?= booking_badge($booking['status']) ?>"><?= booking_label($booking['status']) ?></span></td>
                        <td>
                            <?php if ($booking['status'] === 'pending'): ?>
                                <form method="post" action="<?= site_url('member/bookings/' . $booking['id'] . '/cancel') ?>" onsubmit="return confirm('Cancel this booking?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
