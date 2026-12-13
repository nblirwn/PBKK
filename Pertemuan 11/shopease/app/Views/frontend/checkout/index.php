<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <h1 class="fw-bold mb-4"><i class="bi bi-clipboard-check me-2"></i>Checkout</h1>

    <?php if (! empty($problems)): ?>
        <div class="alert alert-danger">
            <?php foreach ($problems as $problem): ?>
                <?= esc($problem) ?><br>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <form method="post" action="<?= url_to('checkout.store') ?>">
        <div class="row g-4">
                    <?= csrf_field() ?>
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white fw-bold">Pilih Alamat Pengiriman</div>
                    <div class="card-body">
                        <?php foreach ($addresses as $address): ?>
                            <label class="d-block border rounded-3 p-3 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address_id" value="<?= $address['id'] ?>" required>
                                    <label class="form-check-label">
                                        <strong><?= esc($address['label']) ?></strong> - <?= esc($address['receiver']) ?> (<?= esc($address['phone']) ?>)<br>
                                        <small class="text-muted">
                                            <?= esc($address['address']) ?>, <?= esc($address['city']) ?> <?= esc($address['postal_code']) ?>
                                        </small>
                                    </label>
                                </div>
                            </label>
                        <?php endforeach ?>
                        <a class="small" href="<?= url_to('address.create') ?>"><i class="bi bi-plus-lg"></i> Tambah alamat baru</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                    <ul class="list-unstyled small">
                        <?php foreach ($items as $item): ?>
                            <li class="d-flex justify-content-between mb-1">
                                <span><?= esc($item['name']) ?> ×<?= $item['qty'] ?></span>
                                <span><?= rupiah((int) $item['price'] * (int) $item['qty']) ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                    <hr>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
                    <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span><?= rupiah($shippingCost) ?></span></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span><?= rupiah($total) ?></span></div>

                    <button class="btn btn-se w-100 mt-3" type="submit" <?= ! empty($problems) ? 'disabled' : '' ?>>
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </div>
    </form>
</section>

<?= $this->endSection() ?>
