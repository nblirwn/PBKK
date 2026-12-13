<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Venues</h1>

<div class="card shadow mb-4"><div class="card-body">
    <form class="form-inline" method="get" action="<?= site_url('admin/venues') ?>">
        <input class="form-control mr-2 mb-2" name="q" placeholder="Search venues" value="<?= esc((string) $keyword) ?>">
        <select class="form-control mr-2 mb-2" name="category">
            <option value="0">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-success mb-2 mr-2">Search</button>
        <a class="btn btn-light border mb-2" href="<?= site_url('admin/venues/new') ?>">+ Add venue</a>
    </form>
</div></div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-sm">
            <thead><tr><th>No.</th><th>Name</th><th>Category</th><th>Rate per hour</th><th>Hours</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($venues as $venue): ?>
                <tr>
                    <td><?= $venue['id'] ?></td>
                    <td><?= esc($venue['name']) ?></td>
                    <td><?= esc($venue['category_name']) ?></td>
                    <td><?= rupiah($venue['price_per_hour']) ?></td>
                    <td><?= esc(substr($venue['open_time'], 0, 5)) ?>–<?= esc(substr($venue['close_time'], 0, 5)) ?></td>
                    <td>
                        <a class="btn btn-sm btn-light border" href="<?= site_url('admin/venues/' . $venue['id'] . '/edit') ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/venues/' . $venue['id'] . '/delete') ?>" onsubmit="return confirm('Delete this venue?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger border-0">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?= $pager->links() ?>
    </div>
</div>
<?= $this->endSection() ?>
