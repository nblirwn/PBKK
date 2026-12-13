<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Pesanan</h1>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-4">
        <input class="form-control" type="search" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari kode pesanan / nama pelanggan">
    </div>
    <div class="col-md-3">
        <select class="form-select" name="status">
            <option value="">Semua status</option>
            <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st): ?>
                <option value="<?= $st ?>" <?= ($status ?? '') === $st ? 'selected' : '' ?>><?= order_label($st) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-se w-100">Filter</button>
    </div>
</form>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <?php if (empty($orders) || $orders === []): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pesanan.</td></tr>
                <?php endif ?>
                <?php foreach (($orders ?? []) as $order): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($order['code']) ?></td>
                        <td><?= esc($order['customer_name']) ?></td>
                        <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                        <td><?= rupiah($order['total']) ?></td>
                        <td><span class="badge <?= order_badge($order['status']) ?>"><?= order_label($order['status']) ?></span></td>
                        <td><a class="btn btn-outline-primary btn-sm" href="<?= url_to('admin.order.show', $order['id']) ?>">Detail</a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?= ($pager ?? null) ? $pager->links('orders') : '' ?></div>
</div>

<?= $this->endSection() ?>
