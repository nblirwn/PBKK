<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="gc-page-head container">
    <h1>Welcome to GoCourt</h1>
    <p>An introduction to the application: runtime information and folder structure.</p>
</div>

<div class="container gc-welcome">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Runtime information</h6>
                    <dl>
                        <?php foreach ($runtime as $key => $value): ?>
                            <dt><?= $key ?></dt>
                            <dd><?= esc((string) $value) ?></dd>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Folder structure</h6>
                    <div class="small">
                        <?php foreach ($folders as $folder => $description): ?>
                            <div class="gc-folder mb-2">
                                <strong><?= $folder ?></strong>
                                <small><?= esc($description) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
