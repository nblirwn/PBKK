<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Bookings</h1>

<div class="mb-3">
    <a class="btn <?= $status === '' ? 'btn-success' : 'btn-outline-success' ?>" href="<?= site_url('admin/bookings') ?>">All</a>
    <?php foreach ($counts as $key => $count): ?>
        <a class="btn <?= $status === $key ? 'btn-success' : 'btn-outline-success' ?>" href="<?= site_url('admin/bookings?status=' . $key) ?>">
            <?= booking_label($key) ?> <span class="badge badge-light"><?= $count ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table">
            <thead><tr><th>No.</th><th>Member</th><th>Venue</th><th>Schedule</th><th>Note</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= $booking['id'] ?></td>
                    <td><?= esc($booking['user_name']) ?></td>
                    <td><?= esc($booking['venue_name']) ?></td>
                    <td><?= esc($booking['booking_date']) ?><br><small><?= esc(substr($booking['start_time'], 0, 5)) ?> for <?= $booking['duration_hours'] ?> hour(s)</small></td>
                    <td><small><?= esc($booking['note'] ?? '-') ?></small></td>
                    <td><span class="badge badge-<?= booking_badge($booking['status']) ?>"><?= booking_label($booking['status']) ?></span></td>
                    <td>
                        <?php $allowed = \App\Models\BookingModel::TRANSITIONS[$booking['status']] ?? []; ?>
                        <?php foreach ($allowed as $target): ?>
                            <?php if ($target === 'cancelled') { continue; } ?>
                            <form class="d-inline" method="post" action="<?= site_url('admin/bookings/' . $booking['id'] . '/status') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="<?= $target ?>">
                                <button class="btn btn-sm btn-<?= $target === 'approved' ? 'success' : ($target === 'rejected' ? 'danger' : 'primary') ?>">
                                    <?= $target === 'approved' ? 'Approve' : ($target === 'rejected' ? 'Reject' : 'Complete') ?>
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>
