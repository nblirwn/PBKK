<?php $role = session('user_role'); ?>
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url($role === 'admin' ? 'admin' : 'member') ?>">
        Go<span>Court</span>
    </a>

    <hr class="sidebar-divider my-0">
    <li class="nav-item <?= url_is($role === 'admin' ? 'admin' : 'member') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url($role === 'admin' ? 'admin' : 'member') ?>">
            <i class="fas fa-th-large"></i><span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading"><?= $role === 'admin' ? 'Management' : 'My activity' ?></div>

    <?php if ($role === 'admin'): ?>
        <li class="nav-item <?= url_is('admin/venues*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('admin/venues') ?>"><i class="fas fa-map-marker-alt"></i><span>Venues</span></a>
        </li>
        <li class="nav-item <?= url_is('admin/categories*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('admin/categories') ?>"><i class="fas fa-tag"></i><span>Categories</span></a>
        </li>
        <li class="nav-item <?= url_is('admin/bookings*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('admin/bookings') ?>"><i class="fas fa-calendar-check"></i><span>Bookings</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('venues') ?>"><i class="fas fa-external-link-alt"></i><span>Public catalog</span></a>
        </li>
    <?php else: ?>
        <li class="nav-item <?= url_is('member/bookings*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('member/bookings') ?>"><i class="fas fa-calendar-check"></i><span>My bookings</span></a>
        </li>
        <li class="nav-item <?= url_is('venues*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('venues') ?>"><i class="fas fa-search"></i><span>Browse venues</span></a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
</ul>
