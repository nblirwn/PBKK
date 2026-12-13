<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Categories</h1>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-gray-800">Add category</h6></div>
            <div class="card-body">
                <form method="post" action="<?= site_url('admin/categories') ?>">
                    <?= csrf_field() ?>
                    <div class="form-group"><input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" name="name" placeholder="Example: Futsal" value="<?= old('name') ?>"></div>
                    <button class="btn btn-success">Add</button>
                </form>
            </div></div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow"><div class="card-body">
            <table class="table">
                <thead><tr><th>No.</th><th>Name</th><th>Venues</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= $category['id'] ?></td>
                        <td><?= esc($category['name']) ?></td>
                        <td><?= $category['venue_count'] ?></td>
                        <td>
                            <form method="post" action="<?= site_url('admin/categories/' . $category['id'] . '/delete') ?>" onsubmit="return confirm('Delete this category?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-danger" <?= $category['venue_count'] > 0 ? 'disabled title="Still has venues"' : '' ?>>Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
