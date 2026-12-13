<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Pengiriman</h1>

<div class="card border-0 shadow-sm p-3 mb-4">
    <h6 class="fw-bold mb-3">Antrean (dibayar, menunggu kirim)</h6>
    <?php if ($queue === []): ?>
        <p class="text-muted small mb-0">Tidak ada pesanan menunggu pengiriman.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th style="width:330px">Kirim</th></tr></thead>
                <tbody>
                    <?php foreach ($queue as $order): ?>
                        <tr>
                            <td><a class="text-decoration-none" href="<?= url_to('admin.order.show', $order['id']) ?>"><?= esc($order['code']) ?></a></td>
                            <td><?= esc($order['customer_name']) ?></td>
                            <td><?= rupiah($order['total']) ?></td>
                            <td>
                                <form class="d-flex gap-2" method="post" action="<?= url_to('admin.shipment.store') ?>">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <?= csrf_field() ?>
                                    <input class="form-control form-control-sm" type="text" name="courier" placeholder="Kurir" required>
                                    <input class="form-control form-control-sm" type="text" name="tracking_number" placeholder="No. resi" required>
                                    <button class="btn btn-se btn-sm text-nowrap" type="submit">Kirim</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>

<div class="card border-0 shadow-sm p-3">
    <h6 class="fw-bold mb-3">Sedang Dikirim</h6>
    <?php if ($inTransit === []): ?>
        <p class="text-muted small mb-0">Tidak ada paket yang sedang dikirim.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kurir</th><th>Resi</th><th>Dikirim</th></tr></thead>
                <tbody>
                    <?php foreach ($inTransit as $shipment): ?>
                        <tr>
                            <td><?= esc($shipment['code']) ?></td>
                            <td><?= esc($shipment['customer_name']) ?></td>
                            <td><?= esc($shipment['courier']) ?></td>
                            <td><?= esc($shipment['tracking_number']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($shipment['shipped_at'])) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>

<?= $this->endSection() ?>
