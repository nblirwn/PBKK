<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Laporan Penjualan</h1>

<form class="row g-2 mb-4" method="get">
    <div class="col-md-3">
        <label class="form-label small">Dari</label>
        <input class="form-control" type="date" name="from" value="<?= esc($from) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label small">Sampai</label>
        <input class="form-control" type="date" name="to" value="<?= esc($to) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label small">Status</label>
        <select class="form-select" name="status">
            <option value="">Semua (kecuali dibatalkan)</option>
            <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed'] as $st): ?>
                <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= order_label($st) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-end gap-2">
        <button class="btn btn-se flex-grow-1">Terapkan</button>
        <a class="btn btn-outline-primary" href="<?= site_url('admin/report/csv?' . http_build_query(['from' => $from, 'to' => $to, 'status' => $status ?? ''])) ?>">
            <i class="bi bi-download"></i> CSV
        </a>
    </div>
</form>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Tanggal</th><th>Jumlah Pesanan</th><th>Pendapatan</th></tr></thead>
            <tbody>
                <?php $totalRevenue = 0; $totalOrders = 0; ?>
                <?php foreach ($rows as $row): ?>
                    <?php $totalRevenue += (int) $row['revenue']; $totalOrders += (int) $row['orders']; ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                        <td><?= $row['orders'] ?></td>
                        <td><?= rupiah($row['revenue']) ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td></tr>
                <?php endif ?>
            </tbody>
            <?php if ($rows !== []): ?>
                <tfoot>
                    <tr class="fw-bold">
                        <td>Total</td>
                        <td><?= $totalOrders ?></td>
                        <td><?= rupiah($totalRevenue) ?></td>
                    </tr>
                </tfoot>
            <?php endif ?>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
