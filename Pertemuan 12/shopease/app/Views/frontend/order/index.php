<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <h1 class="fw-bold mb-4"><i class="bi bi-receipt me-2"></i>Pesanan Saya</h1>

    <?php if ($orders === []): ?>
        <div class="alert alert-light border text-center py-5">
            <i class="bi bi-receipt fs-1 d-block text-muted mb-2"></i>
            Belum ada pesanan.
            <div class="mt-3"><a class="btn btn-se" href="<?= url_to('catalog') ?>">Mulai belanja</a></div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($order['code']) ?></td>
                                <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                <td><?= rupiah($order['total']) ?></td>
                                <td><span class="badge <?= order_badge($order['status']) ?>"><?= order_label($order['status']) ?></span></td>
                                <td><a class="btn btn-outline-primary btn-sm" href="<?= url_to('order.show', $order['id']) ?>">Detail</a></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif ?>
</section>

<?= $this->endSection() ?>
