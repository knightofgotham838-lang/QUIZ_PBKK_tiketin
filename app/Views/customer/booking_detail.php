<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card card-tiketin p-4">
    <h4 class="mb-3">Detail Booking: <?= esc($booking['booking_code'] ?? '-') ?></h4>
    <?php if (! $booking): ?>
        <div class="alert alert-warning">Data booking tidak ditemukan.</div>
    <?php else: ?>
        <p>Status: <strong><?= esc($booking['status']) ?></strong></p>
        <p>Subtotal: Rp<?= number_format((float)$booking['subtotal'], 0, ',', '.') ?></p>
        <p>Biaya Admin: Rp<?= number_format((float)$booking['admin_fee'], 0, ',', '.') ?></p>
        <p>Total Pembayaran: <strong>Rp<?= number_format((float)$booking['total_amount'], 0, ',', '.') ?></strong></p>
        <p class="text-muted small">Batas pembayaran: <?= esc($booking['expired_at']) ?></p>
    <?php endif; ?>
    <a href="<?= base_url('customer/bookings') ?>" class="btn btn-outline-secondary btn-sm mt-2">Kembali</a>
</div>
<?= $this->endSection() ?>
