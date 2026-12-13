<?php $theme = $theme ?? 'bootstrap5'; ?>

<?php if (session()->has('success')): ?>
    <?php if ($theme === 'bootstrap4'): ?>
        <div class="alert alert-success alert-dismissible fade show mt-4"><?= esc(session('success')) ?><button type="button" class="close" data-dismiss="alert">&times;</button></div>
    <?php else: ?>
        <div class="alert alert-success alert-dismissible fade show"><?= esc(session('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
<?php endif; ?>

<?php if (session()->has('error')): ?>
    <?php if ($theme === 'bootstrap4'): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-4"><?= esc(session('error')) ?><button type="button" class="close" data-dismiss="alert">&times;</button></div>
    <?php else: ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= esc(session('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
<?php endif; ?>

<?php if (isset($errors) || session()->has('errors')): ?>
    <?php $errors = $errors ?? session('errors'); ?>
    <?php if ($theme === 'bootstrap4'): ?>
        <div class="alert alert-warning alert-dismissible fade show mt-4"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul><button type="button" class="close" data-dismiss="alert">&times;</button></div>
    <?php else: ?>
        <div class="alert alert-warning alert-dismissible fade show"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
<?php endif; ?>
