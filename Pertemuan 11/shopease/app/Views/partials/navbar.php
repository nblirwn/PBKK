<nav class="navbar navbar-expand-lg navbar-dark bg-se-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url_to('home') ?>">
            <i class="bi bi-bag-check-fill"></i> ShopEase
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= url_to('home') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url_to('catalog') ?>">Katalog</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kategori</a>
                    <ul class="dropdown-menu">
                        <?php foreach ((new \App\Models\CategoryModel())->orderBy('name')->findAll() as $categoryItem): ?>
                            <li>
                                <a class="dropdown-item" href="<?= url_to('category', $categoryItem['slug']) ?>">
                                    <i class="bi bi-<?= esc($categoryItem['icon'] ?? 'tag') ?> me-1"></i>
                                    <?= esc($categoryItem['name']) ?>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </li>

                <?php if (session()->get('logged_in') && session()->get('role') !== 'customer'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('admin.dashboard') ?>"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <?php endif ?>

                <?php if (session()->get('logged_in') && session()->get('role') === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('order.index') ?>">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('address.index') ?>">Alamat</a></li>
                <?php endif ?>
            </ul>

            <form class="d-flex me-lg-3" method="get" action="<?= url_to('catalog') ?>" role="search">
                <input class="form-control me-2" type="search" name="q" placeholder="Cari produk…"
                       value="<?= esc(service('request')->getGet('q') ?? '') ?>">
                <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <div class="d-flex gap-2 align-items-center">
                <?php if (session()->get('logged_in')): ?>
                    <?php $cartCount = (new \App\Models\CartItemModel())->where('user_id', session('user_id'))->countAllResults(); ?>
                    <a href="<?= url_to('cart') ?>" class="btn btn-outline-light position-relative" title="Keranjang">
                        <i class="bi bi-cart"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $cartCount ?></span>
                        <?php endif ?>
                    </a>
                    <span class="text-white small d-none d-lg-inline">
                        <i class="bi bi-person-circle me-1"></i><?= esc(session('name')) ?>
                    </span>
                    <form method="post" action="<?= url_to('auth.logout') ?>" class="d-inline">
                    <?= csrf_field() ?>
                        <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= url_to('auth.login') ?>" class="btn btn-outline-light">Masuk</a>
                    <a href="<?= url_to('auth.register') ?>" class="btn btn-se">Daftar</a>
                <?php endif ?>
            </div>
        </div>
    </div>
</nav>

<?php if (session()->getFlashdata('success') || session()->getFlashdata('error')): ?>
<div class="container mt-3">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>
</div>
<?php endif ?>
