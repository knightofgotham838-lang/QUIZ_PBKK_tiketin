<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Riwayat Pemesanan</h3>
<div class="card card-tiketin p-4">
    <?php if (empty($bookings)): ?>
        <p class="text-muted mb-0">Belum ada riwayat pemesanan.</p>
    <?php else: ?>
        <table class="table table-hover align-middle">
            <thead><tr><th>Kode Booking</th><th>Tanggal</th><th>Total</th><th>Batas Bayar</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?= esc($b['booking_code']) ?></td>
                    <td><?= esc($b['booking_date']) ?></td>
                    <td>Rp<?= number_format((float)$b['total_amount'], 0, ',', '.') ?></td>
                    <td><?= esc($b['expired_at']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= esc($b['status']) ?></span></td>
                    <td><a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn btn-sm btn-tiketin-primary">Detail</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
