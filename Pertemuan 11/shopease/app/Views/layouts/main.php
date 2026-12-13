<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase - Belanja Mudah, Cepat, dan Aman') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --se-primary: #2f6fed;
            --se-dark:    #10214b;
        }
        body { font-family: "Segoe UI", system-ui, sans-serif; }
        .navbar-brand, .text-se { color: var(--se-primary) !important; }
        .bg-se { background: var(--se-primary); }
        .bg-se-dark { background: var(--se-dark); }
        .btn-se { background: var(--se-primary); color: #fff; border: none; }
        .btn-se:hover { background: #1f55c4; color: #fff; }
        .hero {
            background: linear-gradient(135deg, var(--se-dark) 0%, var(--se-primary) 100%);
            color: #fff;
        }
        .product-card { transition: transform .15s ease, box-shadow .15s ease; height: 100%; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 .6rem 1.2rem rgba(16,33,75,.12); }
        .product-card .card-img-top {
            height: 150px; display: grid; place-items: center;
            background: #eef2fb; font-size: 3rem; color: var(--se-primary);
        }
        .category-tile { text-decoration: none; transition: transform .15s ease; }
        .category-tile:hover { transform: translateY(-3px); }
        .step-icon {
            width: 56px; height: 56px; border-radius: 50%;
            display: grid; place-items: center; font-size: 1.5rem;
            background: #eef2fb; color: var(--se-primary);
        }
        footer a { text-decoration: none; color: #c9d4ee; }
        footer a:hover { color: #fff; }
    </style>
    <?= $style ?? '' ?>
</head>
<body class="d-flex flex-column min-vh-100">

    <?= $this->include('partials/navbar') ?>

    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
