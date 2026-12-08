<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="mb-0">Daftar Acara</h3>
    <form class="d-flex gap-2" method="get" action="<?= base_url('events') ?>">
        <select name="category" class="form-select form-select-sm">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= esc($cat['slug']) ?>" <?= service('request')->getGet('category') === $cat['slug'] ? 'selected' : '' ?>>
                    <?= esc($cat['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari acara..." value="<?= esc(service('request')->getGet('q') ?? '') ?>">
        <button class="btn btn-tiketin-primary btn-sm" type="submit">Cari</button>
    </form>
</div>

<?php if (empty($events)): ?>
    <div class="alert alert-info">Belum ada acara yang dipublikasikan saat ini.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($events as $event): ?>
            <div class="col-md-4">
                <div class="card card-tiketin h-100">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-primary align-self-start mb-2"><?= esc($event['category_name'] ?? 'Acara') ?></span>
                        <h5 class="card-title"><?= esc($event['event_name']) ?></h5>
                        <p class="text-muted small mb-3"><?= esc($event['event_date']) ?> · <?= esc($event['venue']) ?></p>
                        <a href="<?= base_url('events/' . $event['slug']) ?>" class="btn btn-tiketin-primary btn-sm mt-auto">Lihat Detail & Pesan</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
