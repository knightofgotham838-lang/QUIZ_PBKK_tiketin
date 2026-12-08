<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-tiketin-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">TIKETIN</a>
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-outline-light btn-sm" href="<?= base_url('events') ?>">Jelajahi Acara</a>
            <?php if (session()->get('is_logged_in')): ?>
                <a class="btn btn-tiketin-accent btn-sm" href="<?= base_url('customer/dashboard') ?>">Dashboard</a>
            <?php else: ?>
                <a class="btn btn-tiketin-accent btn-sm" href="<?= base_url('login') ?>">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?= $this->renderSection('content') ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
