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
                        <?php foreach (App\Libraries\Catalog::categories() as $categoryItem): ?>
                            <li>
                                <a class="dropdown-item" href="<?= url_to('category', $categoryItem['slug']) ?>">
                                    <i class="bi bi-<?= esc($categoryItem['icon']) ?> me-1"></i>
                                    <?= esc($categoryItem['name']) ?>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </li>
            </ul>

            <form class="d-flex me-lg-3" method="get" action="<?= url_to('catalog') ?>" role="search">
                <input class="form-control me-2" type="search" name="q" placeholder="Cari produk…"
                       value="<?= esc(service('request')->getGet('q') ?? '') ?>">
                <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <div class="d-flex gap-2">
                <a href="<?= url_to('auth.login') ?>" class="btn btn-outline-light">Masuk</a>
                <a href="<?= url_to('auth.register') ?>" class="btn btn-se">Daftar</a>
            </div>
        </div>
    </div>
</nav>
