<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-4">Dashboard Pengelola</h3>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card card-tiketin p-3"><small class="text-muted">Total Acara</small><h3><?= esc($stats['total_events'] ?? 0) ?></h3></div></div>
    <div class="col-md-4"><div class="card card-tiketin p-3"><small class="text-muted">Transaksi Sukses</small><h3><?= esc($stats['total_transactions'] ?? 0) ?></h3></div></div>
    <div class="col-md-4"><div class="card card-tiketin p-3"><small class="text-muted">Total Pendapatan</small><h3>Rp<?= number_format((float)($stats['total_revenue'] ?? 0), 0, ',', '.') ?></h3></div></div>
</div>
<div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('admin/events') ?>" class="btn btn-tiketin-primary btn-sm">Kelola Acara</a>
    <a href="<?= base_url('admin/bookings') ?>" class="btn btn-outline-primary btn-sm">Data Booking</a>
    <a href="<?= base_url('admin/payments') ?>" class="btn btn-outline-primary btn-sm">Data Pembayaran</a>
    <a href="<?= base_url('admin/reports') ?>" class="btn btn-outline-primary btn-sm">Laporan</a>
</div>
<?= $this->endSection() ?>
