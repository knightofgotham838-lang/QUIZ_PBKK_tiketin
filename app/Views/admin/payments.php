<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Data Pembayaran</h3>
<div class="card card-tiketin p-4">
    <table class="table table-hover">
        <thead><tr><th>Referensi</th><th>Metode</th><th>Nominal</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($payments as $p): ?>
            <tr><td><?= esc($p['payment_reference']) ?></td><td><?= esc($p['payment_method']) ?></td><td>Rp<?= number_format((float)$p['amount'], 0, ',', '.') ?></td><td><?= esc($p['payment_status']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
