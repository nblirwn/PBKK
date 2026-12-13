<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="gc-page-head container">
    <h1>About GoCourt</h1>
    <p>A sports venue booking system.</p>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="gc-card">
                <div class="card-body">
                    <p>GoCourt is built on the <strong>CodeIgniter 4</strong> framework using the <strong>MVC</strong> architecture, which separates the application into Model, View, and Controller.</p>
                    <p class="mb-0">Members request bookings from the venue catalog. Admins review each request and update its status. The system rejects overlapping schedules, so a slot can never be booked twice.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="gc-card">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Code layout</h6>
                    <dl class="mb-0 small">
                        <dt>Model</dt><dd>The <code>users</code>, <code>categories</code>, <code>venues</code>, and <code>bookings</code> tables with their validation rules.</dd>
                        <dt>View</dt><dd>Bootstrap 5 layouts for public pages and SB Admin 2 for the dashboard.</dd>
                        <dt>Controller</dt><dd>Receives requests, validates input, and connects models to views.</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
