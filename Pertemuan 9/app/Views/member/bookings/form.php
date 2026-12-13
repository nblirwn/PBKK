<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-1 text-gray-800">Booking: <?= esc($venue['name']) ?></h1>
<p class="text-muted"><?= rupiah($venue['price_per_hour']) ?>/hour, open <?= esc(substr($venue['open_time'], 0, 5)) ?> to <?= esc(substr($venue['close_time'], 0, 5)) ?>, up to <?= $site->maxDurationHours ?> hours per booking</p>

<div class="card shadow"><div class="card-body">
    <form method="post" action="<?= site_url('member/bookings') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="venue_id" value="<?= $venue['id'] ?>">

        <div class="form-row">
            <div class="form-group col-md-4"><label>Date</label>
                <input type="date" class="form-control <?= isset($errors['booking_date']) ? 'is-invalid' : '' ?>" name="booking_date" min="<?= date('Y-m-d') ?>" value="<?= old('booking_date') ?>"></div>
            <div class="form-group col-md-3"><label>Start time</label>
                <input type="time" class="form-control <?= isset($errors['start_time']) ? 'is-invalid' : '' ?>" name="start_time" value="<?= old('start_time') ?>"></div>
            <div class="form-group col-md-3"><label>Duration in hours</label>
                <input type="number" min="1" max="<?= $site->maxDurationHours ?>" class="form-control <?= isset($errors['duration_hours']) ? 'is-invalid' : '' ?>" name="duration_hours" value="<?= old('duration_hours', 1) ?>"></div>
        </div>

        <div class="form-group"><label>Note, optional</label>
            <textarea class="form-control" name="note" rows="2"><?= old('note') ?></textarea></div>

        <a class="btn btn-secondary" href="<?= site_url('venues/' . $venue['slug']) ?>">Cancel</a>
        <button class="btn btn-success">Submit booking</button>
    </form>
</div></div>
<?= $this->endSection() ?>
