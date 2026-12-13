<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Verifikasi Pembayaran</h1>

<div class="card border-0 shadow-sm p-3 mb-4">
    <h6 class="fw-bold mb-3">Menunggu Verifikasi</h6>
    <?php if ($pending === []): ?>
        <p class="text-muted small mb-0">Tidak ada pembayaran menunggu verifikasi.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Kode Pesanan</th><th>Pelanggan</th><th>Jumlah</th><th>Bukti</th><th style="width:340px">Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($pending as $payment): ?>
                        <tr>
                            <td><a class="text-decoration-none" href="<?= url_to('admin.order.show', $payment['order_id']) ?>"><?= esc($payment['code']) ?></a></td>
                            <td><?= esc($payment['customer_name']) ?></td>
                            <td><?= rupiah($payment['amount']) ?></td>
                            <td>
                                <a class="btn btn-outline-primary btn-sm" href="<?= url_to('payment.proof', $payment['id']) ?>" target="_blank">
                                    <i class="bi bi-file-earmark-image"></i> Lihat
                                </a>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <form method="post" action="<?= url_to('admin.payment.approve', $payment['id']) ?>">
                                        <button class="btn btn-success btn-sm" type="submit">
                    <?= csrf_field() ?>Setujui</button>
                                    </form>
                                    <form class="d-flex gap-1 flex-grow-1" method="post" action="<?= url_to('admin.payment.reject', $payment['id']) ?>">
                                        <input class="form-control form-control-sm" type="text" name="note" placeholder="Alasan penolakan" required>
                                        <button class="btn btn-outline-danger btn-sm" type="submit">
                    <?= csrf_field() ?>Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>

<div class="card border-0 shadow-sm p-3">
    <h6 class="fw-bold mb-3">Riwayat Verifikasi</h6>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode Pesanan</th><th>Pelanggan</th><th>Jumlah</th><th>Status</th><th>Catatan</th></tr></thead>
            <tbody>
                <?php if ($history === []): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat.</td></tr>
                <?php endif ?>
                <?php foreach ($history as $payment): ?>
                    <tr>
                        <td><?= esc($payment['code']) ?></td>
                        <td><?= esc($payment['customer_name']) ?></td>
                        <td><?= rupiah($payment['amount']) ?></td>
                        <td><span class="badge <?= payment_badge($payment['status']) ?>"><?= payment_label($payment['status']) ?></span></td>
                        <td class="small text-muted"><?= esc($payment['note'] ?? '-') ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
