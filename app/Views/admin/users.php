<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Kelola Pengguna</h3>
<div class="card card-tiketin p-4">
    <table class="table table-hover align-middle">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= esc($u['name']) ?></td>
                <td><?= esc($u['email']) ?></td>
                <td><?= esc($u['role_name']) ?></td>
                <td><span class="badge bg-<?= $u['status'] === 'active' ? 'success' : 'secondary' ?>"><?= esc($u['status']) ?></span></td>
                <td>
                    <form action="<?= base_url('admin/users/toggle-status/' . $u['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-primary">Ubah Status</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
