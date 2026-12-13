<footer class="bg-se-dark text-light mt-5 py-4">
    <div class="container">
        <div class="row gy-3">
            <div class="col-md-4">
                <h5 class="fw-bold"><i class="bi bi-bag-check-fill"></i> ShopEase</h5>
                <p class="small mb-0">Toko online dengan ribuan produk pilihan, pengiriman cepat, dan garansi uang kembali.</p>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="fw-semibold">Belanja</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= url_to('catalog') ?>">Semua Produk</a></li>
                    <?php foreach ((new \App\Models\CategoryModel())->findAll() as $categoryItem): ?>
                        <li><a href="<?= url_to('category', $categoryItem['slug']) ?>"><?= esc($categoryItem['name']) ?></a></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="col-6 col-md-2">
                <h6 class="fw-semibold">Akun</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= url_to('auth.login') ?>">Masuk</a></li>
                    <li><a href="<?= url_to('auth.register') ?>">Daftar</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-semibold">Kontak</h6>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-envelope"></i> halo@shopease.test</li>
                    <li><i class="bi bi-telephone"></i> 0812-3456-7890</li>
                    <li><i class="bi bi-geo-alt"></i> Surabaya, Indonesia</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="small text-center mb-0">&copy; <?= date("Y") ?> ShopEase</p>
    </div>
</footer>
