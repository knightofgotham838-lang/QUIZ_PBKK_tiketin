<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card card-tiketin p-4">
    <h4 class="mb-3"><?= esc($title) ?></h4>
    <form action="<?= isset($event) ? base_url('admin/events/' . $event['id']) : base_url('admin/events') ?>" method="post">
        <?= csrf_field() ?>
        <?php if (isset($event)): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>
        <div class="mb-3"><label class="form-label">Nama Acara</label><input type="text" name="event_name" class="form-control" value="<?= esc($event['event_name'] ?? '') ?>" required></div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= esc($c['id']) ?>" <?= ($event['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="event_date" class="form-control" value="<?= esc($event['event_date'] ?? '') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Jam Mulai</label><input type="time" name="start_time" class="form-control" value="<?= esc($event['start_time'] ?? '') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Jam Selesai</label><input type="time" name="end_time" class="form-control" value="<?= esc($event['end_time'] ?? '') ?>" required></div>
        </div>
        <div class="mb-3"><label class="form-label">Venue / Tempat</label><input type="text" name="venue" class="form-control" value="<?= esc($event['venue'] ?? '') ?>" required></div>
        <div class="mb-3"><label class="form-label">Alamat Lengkap</label><textarea name="address" class="form-control" required><?= esc($event['address'] ?? '') ?></textarea></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4"><?= esc($event['description'] ?? '') ?></textarea></div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="draft" <?= ($event['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= ($event['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="archived" <?= ($event['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
            </select>
        </div>
        <button class="btn btn-tiketin-primary">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>
