<nav class="navbar navbar-expand-lg gc-nav">
    <div class="container">
        <a class="navbar-brand gc-brand" href="<?= site_url('/') ?>">Go<span>Court</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link <?= url_is('/') ? 'active' : '' ?>" href="<?= site_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= url_is('venues*') ? 'active' : '' ?>" href="<?= site_url('venues') ?>">Venues</a></li>
                <li class="nav-item"><a class="nav-link <?= url_is('about*') ? 'active' : '' ?>" href="<?= site_url('about') ?>">About</a></li>
                <li class="nav-item"><a class="nav-link <?= url_is('contact*') ? 'active' : '' ?>" href="<?= site_url('contact') ?>">Contact</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if (session('user_id') === null): ?>
                    <li class="nav-item"><a class="btn btn-accent btn-sm px-3" href="<?= site_url('login') ?>">Sign in</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url(session('user_role') === 'admin' ? 'admin' : 'member') ?>"><?= esc(session('user_name')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('logout') ?>">Sign out</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
