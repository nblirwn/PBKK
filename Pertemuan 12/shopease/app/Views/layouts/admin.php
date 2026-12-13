<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase Admin') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: "Segoe UI", system-ui, sans-serif; background: #f4f6fb; }
        .sidebar { min-height: 100vh; background: #10214b; }
        .sidebar a { color: #c9d4ee; text-decoration: none; display: block; padding: .55rem 1rem; border-radius: .5rem; margin-bottom: .15rem; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,.08); color: #fff; }
        .text-se { color: #2f6fed !important; }
        .btn-se { background: #2f6fed; color: #fff; border: none; }
        .btn-se:hover { background: #1f55c4; color: #fff; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 sidebar p-3">
            <a class="text-white fw-bold fs-5 mb-3 d-block" href="<?= url_to('home') ?>">
                <i class="bi bi-bag-check-fill me-1"></i> ShopEase
            </a>
            <div class="small text-white-50 mb-2">MENU</div>

            <a href="<?= url_to('admin.dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>

            <?php $isOperator = session()->get('role') === 'operator'; ?>
            <a href="<?= url_to('admin.order.index') ?>"><i class="bi bi-receipt me-2"></i>Pesanan</a>
            <a href="<?= url_to('admin.shipment.index') ?>"><i class="bi bi-truck me-2"></i>Pengiriman</a>
            <a href="<?= url_to('admin.stock') ?>"><i class="bi bi-boxes me-2"></i>Stok</a>

            <?php if (! $isOperator): ?>
                <a href="<?= url_to('admin.payment.index') ?>"><i class="bi bi-cash-coin me-2"></i>Pembayaran</a>
                <a href="<?= url_to('admin.category.index') ?>"><i class="bi bi-tags me-2"></i>Kategori</a>
                <a href="<?= url_to('admin.product.index') ?>"><i class="bi bi-box-seam me-2"></i>Produk</a>
                <a href="<?= url_to('admin.customer.index') ?>"><i class="bi bi-people me-2"></i>Pelanggan</a>
                <a href="<?= url_to('admin.report') ?>"><i class="bi bi-graph-up me-2"></i>Laporan</a>
            <?php endif ?>

            <hr class="border-secondary">
            <div class="small text-white-50 mb-1">Masuk sebagai</div>
            <div class="text-white small mb-2"><?= esc(session('name')) ?> (<?= esc(session('role')) ?>)</div>
            <form method="post" action="<?= url_to('auth.logout') ?>">
                <button class="btn btn-outline-light btn-sm w-100" type="submit">
                    <?= csrf_field() ?>Keluar</button>
            </form>
        </nav>

        <main class="col-md-10 p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?= esc(session()->getFlashdata('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?= esc(session()->getFlashdata('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
