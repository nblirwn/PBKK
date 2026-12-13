<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$paymentStatus = 'belum_bayar';
if ($payment !== null) {
    $paymentStatus = $payment['status'];
}
?>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0">Pesanan <?= esc($order['code']) ?></h1>
        <span class="badge <?= order_badge($order['status']) ?> fs-6"><?= order_label($order['status']) ?></span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Item Pesanan</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= esc($item['product_name']) ?></td>
                                    <td><?= rupiah($item['price']) ?></td>
                                    <td><?= $item['qty'] ?></td>
                                    <td><?= rupiah((int) $item['price'] * (int) $item['qty']) ?></td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top">
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($order['subtotal']) ?></span></div>
                    <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span><?= rupiah($order['shipping_cost']) ?></span></div>
                    <div class="d-flex justify-content-between fw-bold fs-5 mt-2"><span>Total</span><span><?= rupiah($order['total']) ?></span></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Pembayaran</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status</span>
                        <span class="badge <?= payment_badge($paymentStatus) ?>"><?= payment_label($paymentStatus) ?></span>
                    </div>

                    <?php if ($payment !== null): ?>
                        <div class="d-flex justify-content-between"><span>Jumlah</span><span><?= rupiah($payment['amount']) ?></span></div>
                        <div class="d-flex justify-content-between"><span>Bukti transfer</span>
                            <a href="<?= url_to('payment.proof', $payment['id']) ?>" target="_blank">
                                <i class="bi bi-file-earmark-image"></i> Lihat bukti
                            </a>
                        </div>
                        <?php if ($payment['status'] === 'rejected'): ?>
                            <div class="alert alert-danger small mt-3 mb-0">
                                Pembayaran ditolak: <?= esc($payment['note']) ?><br>
                                Silakan unggah bukti baru di bawah.
                            </div>
                        <?php endif ?>
                    <?php endif ?>

                    <?php if ($order['status'] === 'pending_payment'): ?>
                        <form method="post" action="<?= url_to('payment.upload', $order['id']) ?>" enctype="multipart/form-data" class="mt-3">
                    <?= csrf_field() ?>
                            <label class="form-label">Unggah bukti transfer (PNG/JPG, maks 2 MB)</label>
                            <?php if (service('validation')->hasError('proof')): ?>
                                <div class="text-danger small"><?= esc(service('validation')->getError('proof')) ?></div>
                            <?php endif ?>
                            <input class="form-control" type="file" name="proof" accept="image/png,image/jpeg" required>
                            <button class="btn btn-se mt-2" type="submit"><i class="bi bi-upload me-1"></i>Unggah Bukti</button>
                        </form>
                    <?php endif ?>
                </div>
            </div>

            <?php if ($shipment !== null): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white fw-bold">Pengiriman</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between"><span>Kurir</span><span><?= esc($shipment['courier']) ?></span></div>
                        <div class="d-flex justify-content-between"><span>Nomor resi</span><span><?= esc($shipment['tracking_number']) ?></span></div>
                        <div class="d-flex justify-content-between"><span>Dikirim</span><span><?= date('d M Y H:i', strtotime($shipment['shipped_at'])) ?></span></div>
                    </div>
                </div>
            <?php endif ?>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Aksi</div>
                <div class="card-body d-grid gap-2">
                    <?php if ($order['status'] === 'pending_payment'): ?>
                        <form method="post" action="<?= url_to('order.cancel', $order['id']) ?>"
                              onsubmit="return confirm('Batalkan pesanan ini?')">
                    <?= csrf_field() ?>
                            <button class="btn btn-outline-danger w-100" type="submit">Batalkan Pesanan</button>
                        </form>
                    <?php elseif ($order['status'] === 'shipped'): ?>
                        <form method="post" action="<?= url_to('order.confirm', $order['id']) ?>">
                            <button class="btn btn-success w-100" type="submit">
                    <?= csrf_field() ?>Pesanan Sudah Diterima</button>
                        </form>
                    <?php endif ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Alamat &amp; Riwayat Status</div>
                <div class="card-body">
                    <p class="small text-muted"><?= esc($order['shipping_address']) ?></p>
                    <hr>
                    <ul class="list-unstyled small mb-0">
                        <?php foreach ($logs as $log): ?>
                            <li class="mb-2">
                                <span class="badge <?= order_badge($log['status']) ?>"><?= order_label($log['status']) ?></span><br>
                                <span class="text-muted"><?= date('d M Y H:i', strtotime($log['created_at'])) ?> - <?= esc($log['note'] ?? '') ?><?= $log['user_name'] ? ' (' . esc($log['user_name']) . ')' : '' ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
