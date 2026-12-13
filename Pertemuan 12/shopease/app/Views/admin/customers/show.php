<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4"><?= esc($customer['name']) ?></h1>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">Informasi Akun</h6>
            <div class="d-flex justify-content-between"><span class="text-muted">Email</span><span><?= esc($customer['email']) ?></span></div>
            <div class="d-flex justify-content-between"><span class="text-muted">Terdaftar</span><span><?= date('d M Y', strtotime($customer['created_at'])) ?></span></div>
            <hr>
            <h6 class="fw-bold mb-2">Alamat</h6>
            <?php if ($addresses === []): ?>
                <span class="text-muted small">Belum ada alamat.</span>
            <?php endif ?>
            <?php foreach ($addresses as $address): ?>
                <div class="border rounded-3 p-2 mb-2 small">
                    <strong><?= esc($address['label']) ?></strong> - <?= esc($address['receiver']) ?><br>
                    <span class="text-muted"><?= esc($address['address']) ?>, <?= esc($address['city']) ?> <?= esc($address['postal_code']) ?></span>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">Riwayat Pesanan</h6>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if ($orders === []): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada pesanan.</td></tr>
                        <?php endif ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><a class="text-decoration-none" href="<?= url_to('admin.order.show', $order['id']) ?>"><?= esc($order['code']) ?></a></td>
                                <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                <td><?= rupiah($order['total']) ?></td>
                                <td><span class="badge <?= order_badge($order['status']) ?>"><?= order_label($order['status']) ?></span></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
