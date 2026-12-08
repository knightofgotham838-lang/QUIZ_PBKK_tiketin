<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Dashboard Customer</h3>
    <div class="d-flex gap-2">
        <a href="<?= base_url('customer/bookings') ?>" class="btn btn-outline-primary btn-sm">Riwayat Booking</a>
        <a href="<?= base_url('customer/tickets') ?>" class="btn btn-tiketin-primary btn-sm">E-Ticket Saya</a>
    </div>
</div>
<div class="card card-tiketin p-4">
    <h5 class="mb-3">Pemesanan Terbaru</h5>
    <?php if (empty($bookings)): ?>
        <p class="text-muted mb-0">Belum ada pemesanan. <a href="<?= base_url('events') ?>">Jelajahi acara sekarang</a>.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr><th>Kode</th><th>Acara</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= esc($b['booking_code']) ?></td>
                        <td><?= esc($b['event_name']) ?></td>
                        <td><?= esc($b['event_date']) ?></td>
                        <td>Rp<?= number_format((float)$b['total_amount'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-secondary"><?= esc($b['status']) ?></span></td>
                        <td><a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
