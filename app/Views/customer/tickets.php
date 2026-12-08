<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">E-Ticket Saya</h3>
<div class="row g-3">
    <?php if (empty($tickets)): ?>
        <div class="col-12"><div class="alert alert-info">Belum ada e-ticket yang diterbitkan.</div></div>
    <?php else: ?>
        <?php foreach ($tickets as $t): ?>
            <div class="col-md-6">
                <div class="card card-tiketin p-3">
                    <h5><?= esc($t['event_name']) ?></h5>
                    <p class="text-muted small mb-2"><?= esc($t['event_date']) ?> · <?= esc($t['venue']) ?></p>
                    <p class="mb-1">Kode Tiket: <strong><?= esc($t['ticket_code']) ?></strong></p>
                    <p class="mb-3">Status: <span class="badge bg-success"><?= esc($t['status']) ?></span></p>
                    <a href="<?= base_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-tiketin-primary btn-sm">Unduh PDF</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
