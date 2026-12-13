<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['receipt', 'Total Pesanan', $totalOrders],
        ['cash-coin', 'Pendapatan 14 Hari', rupiah($revenue14)],
        ['people', 'Pelanggan', $customers],
        ['box-seam', 'Produk Aktif', $products],
    ];
    foreach ($cards as [$icon, $label, $value]): ?>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-<?= $icon ?> text-se fs-4"></i>
                    <div class="small text-muted"><?= $label ?></div>
                    <div class="fw-bold fs-4"><?= $value ?></div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">Distribusi Status Pesanan</h6>
            <?php if ($statusCounts === []): ?>
                <p class="text-muted small mb-0">Belum ada pesanan.</p>
            <?php else: ?>
                <?php foreach ($statusCounts as $status => $count): ?>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge <?= order_badge($status) ?>"><?= order_label($status) ?></span>
                        <strong><?= $count ?></strong>
                    </div>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">Produk Terlaris</h6>
            <ol class="small mb-0">
                <?php foreach ($bestSellers as $product): ?>
                    <li class="mb-1"><?= esc($product['name']) ?> - <?= $product['sold'] ?> terjual (stok <?= $product['stock'] ?>)</li>
                <?php endforeach ?>
            </ol>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-3">
    <h6 class="fw-bold mb-3">Pesanan Terbaru</h6>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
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

<?= $this->endSection() ?>
