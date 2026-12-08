<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card card-tiketin p-4">
    <h4 class="mb-3">Validasi QR Code Check-in</h4>
    <div class="input-group mb-3">
        <input type="text" id="qrTokenInput" class="form-control" placeholder="Tempel atau pindai QR Token...">
        <button class="btn btn-tiketin-primary" id="btnValidate">Validasi Tiket</button>
    </div>
    <div id="scanResult"></div>
</div>
<script>
document.getElementById('btnValidate').addEventListener('click', async () => {
    const token = document.getElementById('qrTokenInput').value;
    const res = await fetch('<?= base_url('officer/validate-qr') ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
        body: JSON.stringify({qr_token: token})
    });
    const data = await res.json();
    document.getElementById('scanResult').innerHTML =
        `<div class="alert alert-${data.valid ? 'success' : 'danger'}">${data.message}</div>`;
});
</script>
<?= $this->endSection() ?>
