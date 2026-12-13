<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="fw-bold mb-4">Data Pelanggan</h1>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Pesanan</th><th>Total Belanja</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($customer['name']) ?></td>
                        <td><?= esc($customer['email']) ?></td>
                        <td><?= date('d M Y', strtotime($customer['created_at'])) ?></td>
                        <td><?= $customer['order_count'] ?></td>
                        <td><?= rupiah($customer['total_spent']) ?></td>
                        <td><a class="btn btn-outline-primary btn-sm" href="<?= url_to('admin.customer.show', $customer['id']) ?>">Detail</a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
