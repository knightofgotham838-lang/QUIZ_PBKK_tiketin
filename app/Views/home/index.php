<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="p-5 mb-4 bg-tiketin-primary text-white rounded-3">
    <h1 class="display-6 fw-bold">Pesan Tiket Acara Favorit dengan Mudah</h1>
    <p class="lead">Seminar, konser, kegiatan pendidikan, festival, hingga acara komunitas dalam satu platform.</p>
    <a href="<?= base_url('events') ?>" class="btn btn-tiketin-accent btn-lg">Cari Acara</a>
</div>

<h4 class="mb-3">Acara Terbaru</h4>
<div class="row g-3">
    <?php foreach ($events as $event): ?>
        <div class="col-md-4">
            <div class="card card-tiketin h-100">
                <div class="card-body">
                    <h5 class="card-title"><?= esc($event['event_name']) ?></h5>
                    <p class="text-muted small mb-2"><?= esc($event['event_date']) ?> · <?= esc($event['venue']) ?></p>
                    <a href="<?= base_url('events/' . $event['slug']) ?>" class="btn btn-tiketin-primary btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
