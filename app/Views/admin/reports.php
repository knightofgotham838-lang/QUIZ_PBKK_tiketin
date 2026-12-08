<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Laporan Penjualan</h3>
<div class="card card-tiketin p-4">
    <p>Total Acara: <strong><?= esc($stats['total_events'] ?? 0) ?></strong></p>
    <p>Total Transaksi Sukses: <strong><?= esc($stats['total_transactions'] ?? 0) ?></strong></p>
    <p>Total Pendapatan: <strong>Rp<?= number_format((float)($stats['total_revenue'] ?? 0), 0, ',', '.') ?></strong></p>
</div>
<?= $this->endSection() ?>
