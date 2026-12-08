<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card card-tiketin p-4">
            <h2 class="mb-2"><?= esc($event['event_name']) ?></h2>
            <p class="text-muted mb-3">
                <i class="bi bi-calendar-event"></i> <?= esc($event['event_date']) ?> (<?= esc($event['start_time']) ?> - <?= esc($event['end_time']) ?>)<br>
                <i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?> — <?= esc($event['address']) ?>
            </p>
            <hr>
            <p><?= nl2br(esc($event['description'] ?? '')) ?></p>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card card-tiketin p-4">
            <h5 class="mb-3">Pilih Kategori Tiket</h5>
            <?php if (empty($tickets)): ?>
                <p class="text-muted">Belum ada kategori tiket tersedia.</p>
            <?php else: ?>
                <form action="<?= base_url('customer/bookings') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="event_id" value="<?= esc($event['id']) ?>">
                    <?php foreach ($tickets as $i => $t): ?>
                        <?php $avail = max(0, (int)$t['quota'] - (int)$t['reserved_qty'] - (int)$t['sold_qty']); ?>
                        <div class="border rounded p-3 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong><?= esc($t['ticket_name']) ?></strong>
                                <span class="text-primary fw-bold">Rp<?= number_format((float)$t['price'], 0, ',', '.') ?></span>
                            </div>
                            <small class="text-muted d-block mb-2">Tersedia: <?= $avail ?> tiket (Maks. <?= esc($t['max_per_order']) ?>)</small>
                            <input type="hidden" name="items[<?= $i ?>][ticket_category_id]" value="<?= esc($t['id']) ?>">
                            <input type="number" name="items[<?= $i ?>][quantity]" class="form-control form-control-sm" min="0" max="<?= min($avail, (int)$t['max_per_order']) ?>" value="0">
                        </div>
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-tiketin-accent w-100 mt-2">Pesan Tiket</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
