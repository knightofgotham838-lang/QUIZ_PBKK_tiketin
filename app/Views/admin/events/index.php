<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Acara</h3>
    <a href="<?= base_url('admin/events/create') ?>" class="btn btn-tiketin-primary btn-sm">+ Tambah Acara</a>
</div>
<div class="card card-tiketin p-4">
    <table class="table table-hover align-middle">
        <thead><tr><th>Nama Acara</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($events as $e): ?>
            <tr>
                <td><?= esc($e['event_name']) ?></td>
                <td><?= esc($e['event_date']) ?></td>
                <td><?= esc($e['venue']) ?></td>
                <td><span class="badge bg-info text-dark"><?= esc($e['status']) ?></span></td>
                <td><a href="<?= base_url('admin/events/' . $e['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
