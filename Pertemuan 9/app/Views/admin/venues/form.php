<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $venue === null ? 'Add venue' : 'Edit venue' ?></h1>

<div class="card shadow"><div class="card-body">
    <form method="post" enctype="multipart/form-data" action="<?= $venue === null ? site_url('admin/venues') : site_url('admin/venues/' . $venue['id']) ?>">
        <?= csrf_field() ?>

        <div class="form-group"><label>Name</label>
            <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" name="name" value="<?= old('name', $venue['name'] ?? '') ?>"></div>

        <div class="form-group"><label>Slug, leave empty for automatic</label>
            <input class="form-control <?= isset($errors['slug']) ? 'is-invalid' : '' ?>" name="slug" value="<?= old('slug', $venue['slug'] ?? '') ?>"></div>

        <div class="form-row">
            <div class="form-group col-md-4"><label>Category</label>
                <select class="form-control <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" name="category_id">
                    <option value="">choose category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" <?= (string) old('category_id', $venue['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="form-group col-md-4"><label>Rate per hour in rupiah</label>
                <input type="number" class="form-control <?= isset($errors['price_per_hour']) ? 'is-invalid' : '' ?>" name="price_per_hour" value="<?= old('price_per_hour', $venue['price_per_hour'] ?? '') ?>"></div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-3"><label>Opening time</label>
                <input type="time" class="form-control <?= isset($errors['open_time']) ? 'is-invalid' : '' ?>" name="open_time" value="<?= old('open_time', substr($venue['open_time'] ?? '08:00', 0, 5)) ?>"></div>
            <div class="form-group col-md-3"><label>Closing time</label>
                <input type="time" class="form-control <?= isset($errors['close_time']) ? 'is-invalid' : '' ?>" name="close_time" value="<?= old('close_time', substr($venue['close_time'] ?? '21:00', 0, 5)) ?>"></div>
        </div>

        <div class="form-group"><label>Photo. JPG, PNG, or WEBP, up to 2 MB<?= $venue !== null ? '' : ', required' ?></label>
            <input type="file" class="form-control-file <?= isset($errors['photo']) ? 'is-invalid' : '' ?>" name="photo" accept="image/jpeg,image/png,image/webp"></div>

        <div class="form-group"><label>Description</label>
            <textarea class="form-control" name="description" rows="4"><?= old('description', $venue['description'] ?? '') ?></textarea></div>

        <a class="btn btn-secondary" href="<?= site_url('admin/venues') ?>">Cancel</a>
        <button class="btn btn-success">Save</button>
    </form>
</div></div>
<?= $this->endSection() ?>
