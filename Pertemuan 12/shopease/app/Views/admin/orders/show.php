<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Pesanan <?= esc($order['code']) ?></h1>
    <span class="badge <?= order_badge($order['status']) ?> fs-6"><?= order_label($order['status']) ?></span>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Item</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Harga saat dibeli</th><th>Qty</th><th>Subtotal</th></tr></thead>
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
                <div class="d-flex justify-content-between fw-bold mt-2"><span>Total</span><span><?= rupiah($order['total']) ?></span></div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Pembayaran</div>
            <div class="card-body">
                <?php if ($payment === null): ?>
                    <span class="text-muted">Belum ada pembayaran.</span>
                <?php else: ?>
                    <div class="d-flex justify-content-between">
                        <span class="badge <?= payment_badge($payment['status']) ?>"><?= payment_label($payment['status']) ?></span>
                        <span><?= rupiah($payment['amount']) ?></span>
                    </div>
                    <div class="mt-2">
                        <a class="btn btn-outline-primary btn-sm" href="<?= url_to('payment.proof', $payment['id']) ?>" target="_blank">
                            <i class="bi bi-file-earmark-image"></i> Lihat bukti transfer
                        </a>
                    </div>
                    <?php if ($payment['status'] === 'waiting_verification'): ?>
                        <div class="row g-2 mt-3">
                            <div class="col-md-6">
                                <form method="post" action="<?= url_to('admin.payment.approve', $payment['id']) ?>">
                                    <button class="btn btn-success w-100" type="submit">
                    <?= csrf_field() ?>Setujui Pembayaran</button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <form method="post" action="<?= url_to('admin.payment.reject', $payment['id']) ?>">
                                    <input class="form-control form-control-sm mb-1" type="text" name="note" placeholder="Alasan penolakan" required>
                                    <button class="btn btn-outline-danger btn-sm w-100" type="submit">
                    <?= csrf_field() ?>Tolak Pembayaran</button>
                                </form>
                            </div>
                        </div>
                    <?php elseif ($payment['verified_by']): ?>
                        <div class="small text-muted mt-2">Diproses pada <?= date('d M Y H:i', strtotime($payment['verified_at'])) ?></div>
                    <?php endif ?>
                <?php endif ?>
            </div>
        </div>

        <?php if ($shipment !== null): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Pengiriman</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between"><span>Kurir</span><span><?= esc($shipment['courier']) ?></span></div>
                    <div class="d-flex justify-content-between"><span>Resi</span><span><?= esc($shipment['tracking_number']) ?></span></div>
                </div>
            </div>
        <?php endif ?>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Aksi</div>
            <div class="card-body">
                <?php if ($order['status'] === 'processing'): ?>
                    <form method="post" action="<?= url_to('admin.shipment.store') ?>">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <?= csrf_field() ?>
                        <label class="form-label small">Kurir</label>
                        <input class="form-control mb-2" type="text" name="courier" placeholder="JNE / J&T / SiCepat" required>
                        <label class="form-label small">Nomor Resi</label>
                        <input class="form-control mb-2" type="text" name="tracking_number" required>
                        <button class="btn btn-se w-100" type="submit">Kirim Pesanan</button>
                    </form>
                <?php endif ?>

                <?php if (in_array($order['status'], ['pending_payment', 'waiting_verification', 'processing'], true)): ?>
                    <form method="post" action="<?= url_to('admin.order.cancel', $order['id']) ?>" class="mt-2"
                          onsubmit="return confirm('Batalkan pesanan dan kembalikan stok?')">
                    <?= csrf_field() ?>
                        <button class="btn btn-outline-danger w-100" type="submit">Batalkan Pesanan</button>
                    </form>
                <?php endif ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Riwayat Status</div>
            <div class="card-body">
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

<?= $this->endSection() ?>
