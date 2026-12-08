<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\ETicketModel;
use App\Models\UserModel;

class TicketService
{
    public function issueTicketsForBooking(int $bookingId, int $userId): array
    {
        $user = (new UserModel())->find($userId);
        $items = (new BookingItemModel())->where('booking_id', $bookingId)->findAll();
        $eTicketModel = new ETicketModel();

        $issued = [];
        $now = date('Y-m-d H:i:s');

        foreach ($items as $item) {
            for ($i = 0; $i < (int) $item['quantity']; $i++) {
                $ticketCode = 'ETK-' . strtoupper(bin2hex(random_bytes(4)));
                $qrToken = hash('sha256', $ticketCode . '|' . $item['id'] . '|' . bin2hex(random_bytes(16)));

                $id = $eTicketModel->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $user['name'] ?? 'Peserta',
                    'attendee_email'  => $user['email'] ?? '',
                    'qr_token'        => $qrToken,
                    'status'          => 'Valid',
                    'issued_at'       => $now,
                ], true);

                $issued[] = $eTicketModel->find($id);
            }
        }

        return $issued;
    }
}
