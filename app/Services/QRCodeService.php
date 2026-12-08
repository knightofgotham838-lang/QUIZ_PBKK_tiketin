<?php

namespace App\Services;

use App\Models\CheckInModel;
use chillerlan\QRCode\QRCode;
use Config\Database;

class QRCodeService
{
    public function renderDataUri(string $qrToken): string
    {
        return (new QRCode())->render($qrToken);
    }

    public function validateAndCheckIn(string $qrToken, int $officerId): array
    {
        $db = Database::connect();
        $db->transException(true)->transStart();

        // Locking atomik agar tidak bisa dipakai dua petugas bersamaan (PRD 11.4)
        $ticket = $db->query(
            'SELECT et.*, b.status AS booking_status, e.event_name
             FROM e_tickets et
             JOIN booking_items bi ON bi.id = et.booking_item_id
             JOIN bookings b ON b.id = bi.booking_id
             JOIN events e ON e.id = b.event_id
             WHERE et.qr_token = ? FOR UPDATE',
            [$qrToken]
        )->getRowArray();

        $now = date('Y-m-d H:i:s');
        if (! $ticket) {
            $db->transComplete();
            return ['valid' => false, 'message' => 'QR Code tidak dikenali.'];
        }

        $checkInModel = new CheckInModel();

        if ($ticket['booking_status'] !== 'Paid' || $ticket['status'] !== 'Valid') {
            $checkInModel->insert([
                'e_ticket_id'  => $ticket['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'rejected',
            ]);
            $db->transComplete();

            $reason = $ticket['status'] === 'Used' ? 'Tiket sudah digunakan sebelumnya.' : 'Tiket tidak valid atau belum dibayar.';
            return ['valid' => false, 'message' => $reason, 'ticket' => $ticket];
        }

        $db->table('e_tickets')->where('id', $ticket['id'])->update(['status' => 'Used']);
        $checkInModel->insert([
            'e_ticket_id'  => $ticket['id'],
            'officer_id'   => $officerId,
            'checkin_time' => $now,
            'status'       => 'success',
        ]);

        $db->transComplete();

        return ['valid' => true, 'message' => 'Check-in berhasil.', 'ticket' => $ticket];
    }
}
