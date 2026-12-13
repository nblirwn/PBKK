<?php helper('app_helper'); ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Access Denied · GoCourt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5 text-center">
        <h1 class="display-1 fw-bold">403</h1>
        <p class="lead">You do not have permission to view this page.</p>
        <p class="text-muted">This page is restricted to the <?= esc(implode(' and ', array_map('role_label', $allowedRoles))) ?> role.</p>
        <a class="btn btn-accent" href="<?= site_url('/') ?>">Back to home</a>
    </div>
</body>
</html>
