<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Data Pemesanan</h3>
<div class="card card-tiketin p-4">
    <table class="table table-hover">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr><td><?= esc($b['booking_code']) ?></td><td><?= esc($b['booking_date']) ?></td><td>Rp<?= number_format((float)$b['total_amount'], 0, ',', '.') ?></td><td><?= esc($b['status']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
