<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="gc-page-head container">
    <h1>Contact</h1>
    <p>Send your questions or feedback using the form below.</p>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="gc-card">
                <div class="card-body">
                    <form method="post" action="<?= site_url('contact') ?>">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" name="name" value="<?= old('name') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" name="email" value="<?= old('email') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" name="subject" value="<?= old('subject') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control <?= isset($errors['body']) ? 'is-invalid' : '' ?>" name="body" rows="4"><?= old('body') ?></textarea>
                        </div>
                        <button class="btn btn-accent">Send message</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="gc-card">
                <div class="card-body">
                    <h6 class="mb-3">Office</h6>
                    <p class="small mb-1">Jl. Contoh No. 123, Surabaya</p>
                    <p class="small mb-1">Phone 031 555 0123</p>
                    <p class="small mb-0">halo@gocourt.example</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
