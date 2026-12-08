<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-tiketin p-4">
            <h4 class="mb-3">Masuk ke TIKETIN</h4>
            <form action="<?= base_url('auth/login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-tiketin-primary w-100">Masuk</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
