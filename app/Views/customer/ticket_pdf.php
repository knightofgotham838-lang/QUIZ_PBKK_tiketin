<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><style>body{font-family:sans-serif;padding:24px;} .box{border:1px solid #cbd5e1;padding:20px;border-radius:8px;}</style></head>
<body>
<div class="box">
    <h2>E-TICKET TIKETIN</h2>
    <p><strong>Kode Tiket:</strong> <?= esc($ticket['ticket_code']) ?></p>
    <p><strong>Peserta:</strong> <?= esc($ticket['attendee_name']) ?> (<?= esc($ticket['attendee_email']) ?>)</p>
    <p><strong>Status:</strong> <?= esc($ticket['status']) ?></p>
    <img src="<?= $qrDataUri ?>" alt="QR Code" width="160">
</div>
</body>
</html>
